<?php
/**
 * POJOK PS - Decision Tree Engine C4.5 & Tree Renderer
 */

class DecisionTreeC45 {
    private $pdo;
    private $tree;
    private $attributes = ['jenis_konsol', 'hari_booking', 'jam_bin', 'durasi_bin', 'metode_pembayaran', 'status_keanggotaan'];
    private $target = 'status_booking';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    private function entropy($data) {
        $total = count($data);
        if ($total === 0) return 0;
        $counts = array_count_values(array_column($data, $this->target));
        $ent = 0;
        foreach ($counts as $c) {
            $p = $c / $total;
            $ent -= $p * log($p, 2);
        }
        return $ent;
    }

    private function infoGain($data, $attr) {
        $totalEnt = $this->entropy($data);
        $total = count($data);
        if ($total === 0) return 0;

        $splitData = [];
        foreach ($data as $row) {
            $splitData[$row[$attr]][] = $row;
        }

        $subsetEnt = 0;
        foreach ($splitData as $sub) {
            $p = count($sub) / $total;
            $subsetEnt += $p * $this->entropy($sub);
        }

        return $totalEnt - $subsetEnt;
    }

    public function buildTree($data, $attributesLeft) {
        $targets = array_column($data, $this->target);
        $uniqueTargets = array_unique($targets);

        if (count($uniqueTargets) === 1) {
            return ['type' => 'leaf', 'class' => reset($uniqueTargets), 'count' => count($data)];
        }

        if (empty($attributesLeft)) {
            $counts = array_count_values($targets);
            arsort($counts);
            return ['type' => 'leaf', 'class' => key($counts), 'count' => count($data)];
        }

        $bestGain = -1;
        $bestAttr = null;
        foreach ($attributesLeft as $attr) {
            $gain = $this->infoGain($data, $attr);
            if ($gain > $bestGain) {
                $bestGain = $gain;
                $bestAttr = $attr;
            }
        }

        if ($bestGain <= 0) {
            $counts = array_count_values($targets);
            arsort($counts);
            return ['type' => 'leaf', 'class' => key($counts), 'count' => count($data)];
        }

        $treeNode = [
            'type' => 'node',
            'attribute' => $bestAttr,
            'gain' => round($bestGain, 4),
            'children' => []
        ];

        $nextAttrs = array_diff($attributesLeft, [$bestAttr]);
        $splitData = [];
        foreach ($data as $row) {
            $splitData[$row[$bestAttr]][] = $row;
        }

        foreach ($splitData as $val => $subRows) {
            $treeNode['children'][$val] = $this->buildTree($subRows, $nextAttrs);
        }

        return $treeNode;
    }

    public function trainModel() {
        $stmt = $this->pdo->query("SELECT * FROM dataset_booking");
        $dataset = $stmt->fetchAll();
        $this->tree = $this->buildTree($dataset, $this->attributes);
        return $this->tree;
    }

    public function predict($tree, $sample) {
        if ($tree['type'] === 'leaf') return $tree['class'];
        $attr = $tree['attribute'];
        $val = $sample[$attr] ?? null;
        if (isset($tree['children'][$val])) {
            return $this->predict($tree['children'][$val], $sample);
        }
        return 'Selesai';
    }
}

/**
 * Fungsi pembantu rekursif untuk menampilkan struktur pohon keputusan Decision Tree C4.5
 */
function renderTreeHtml($node, $indent = 0) {
    if (!$node) return;
    $padding = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $indent);
    if ($node['type'] === 'leaf') {
        echo "<div>{$padding}└── <span class='text-emerald-400 font-bold'>[HASIL: " . htmlspecialchars($node['class']) . "]</span> <span class='text-slate-400'>(" . $node['count'] . " data)</span></div>";
        return;
    }
    echo "<div>{$padding}├── <span class='text-cyan-300 font-bold'>[ATRIBUT: " . htmlspecialchars($node['attribute']) . "]</span> <span class='text-[10px] text-slate-400'>(Gain: " . $node['gain'] . ")</span></div>";
    foreach ($node['children'] as $val => $child) {
        echo "<div>{$padding}&nbsp;&nbsp;├── <span class='text-amber-300 font-semibold'>JIKA " . htmlspecialchars($node['attribute']) . " = '" . htmlspecialchars($val) . "'</span></div>";
        renderTreeHtml($child, $indent + 1);
    }
}
