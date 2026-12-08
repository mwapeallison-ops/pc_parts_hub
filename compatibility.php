<?php
// Read a named line from the existing Specifications field.
function part_spec($part, $key) {
    foreach (preg_split('/\r?\n/', $part['specifications'] ?? '') as $line) {
        $pair = explode(':', $line, 2);
        if (count($pair) === 2 && strcasecmp(trim($pair[0]), $key) === 0) {
            return strtoupper(trim($pair[1]));
        }
    }
    return '';
}

// An empty message means no conflict was found in these three rules.
function compatibility_error($parts) {
    $selected = [];
    foreach ($parts as $part) {
        $category = $part['category'];
        if (!in_array($category, ['CPU', 'Motherboard', 'RAM', 'Case'], true)) continue;
        if (isset($selected[$category]) && $selected[$category]['id'] != $part['id']) {
            return 'Remove your current '.$category.' before choosing a different one.';
        }
        $selected[$category] = $part;
    }
    if (isset($selected['CPU'], $selected['Motherboard'])) {
        $cpu = part_spec($selected['CPU'], 'Socket');
        $board = part_spec($selected['Motherboard'], 'Socket');
        if (!$cpu || !$board) return 'CPU or motherboard socket information is missing.';
        if ($cpu !== $board) return "CPU socket ($cpu) does not match motherboard socket ($board).";
    }
    if (isset($selected['RAM'], $selected['Motherboard'])) {
        $ram = part_spec($selected['RAM'], 'Type');
        $board = part_spec($selected['Motherboard'], 'Memory');
        if (!$ram || !$board) return 'RAM or motherboard memory type is missing.';
        if ($ram !== $board) return "RAM type ($ram) does not match motherboard memory ($board).";
    }
    if (isset($selected['Case'], $selected['Motherboard'])) {
        $board = part_spec($selected['Motherboard'], 'Form factor');
        $sizes = part_spec($selected['Case'], 'Supported motherboards');
        if (!$board || !$sizes) return 'Motherboard or case size information is missing.';
        if (!in_array($board, array_map('trim', explode(',', $sizes)), true)) {
            return "The case does not support a $board motherboard.";
        }
    }
    return '';
}
