<?php
// Basic validation using arrays, foreach, and IF statements.
$components = array("cpu" => "CPU", "motherboard" => "Motherboard", "ram" => "Memory",
    "gpu" => "Graphics Card", "storage" => "Storage", "psu" => "Power Supply", "case" => "PC Case", "cooler" => "CPU Cooler");
function component_matches($product, $label) {
    if ($label == "Storage") { return $product["subcategory"] == "SSD" || $product["subcategory"] == "HDD"; }
    return $product["subcategory"] == $label;
}
function check_build($catalogue, $components, $input, &$selected, &$messages) {
    $selected = array();
    $messages = array();
    if (!is_array($input)) { $messages[] = "Invalid selection."; return false; }
    foreach ($components as $type => $label) {
        if (isset($input[$type]) && is_scalar($input[$type])) {
            $id = (int) $input[$type];
            if ($id > 0) {
                foreach ($catalogue as $p) {
                    if ($p["id"] == $id && $p["stock"] > 0 && component_matches($p, $label)) {
                        $selected[$type] = $p;
                    }
                }
                if (!isset($selected[$type])) { $messages[] = "Invalid or unavailable " . $label; }
            }
        }
    }
    if (count($selected) == 0) { $messages[] = "Choose at least one component."; }
    // The database uses named specifications rather than a separate product_specs table.
    $rules = array(
        array("cpu", "Socket", "motherboard", "Socket", "equal", "CPU and motherboard socket mismatch."),
        array("ram", "RAM Type", "motherboard", "RAM Type", "contains", "RAM type mismatch."),
        array("ram", "RAM Type", "cpu", "RAM Type", "contains", "CPU RAM type mismatch."),
        array("motherboard", "Form Factor", "case", "Supported Form Factors", "contains", "Case form factor mismatch."),
        array("gpu", "GPU Length", "case", "Max GPU Length", "number", "GPU is too long for the case."),
        array("gpu", "Recommended PSU", "psu", "Wattage", "number", "PSU wattage is too low."),
        array("cpu", "Socket", "cooler", "Supported Sockets", "contains", "Cooler socket mismatch.")
    );
    foreach ($rules as $rule) {
        if (isset($selected[$rule[0]]) && isset($selected[$rule[2]])) {
            $a = (array) $selected[$rule[0]]["specs"];
            $b = (array) $selected[$rule[2]]["specs"];
            if (!isset($a[$rule[1]]) || !isset($b[$rule[3]]) || $a[$rule[1]] == "" || $b[$rule[3]] == "") {
                $messages[] = "Cannot verify " . $rule[1] . " for " . $rule[0] . " and " . $rule[2];
            } else {
                $x = $a[$rule[1]]; $y = $b[$rule[3]];
                if ($rule[4] == "equal" && strcasecmp($x, $y) != 0) { $messages[] = $rule[5]; }
                elseif ($rule[4] == "contains" && stripos($y, $x) === false) { $messages[] = $rule[5]; }
                elseif ($rule[4] == "number" && (!is_numeric($x) || !is_numeric($y) || (float) $x > (float) $y)) { $messages[] = $rule[5]; }
            }
        }
    }
    if (isset($selected["storage"]) && isset($selected["motherboard"])) {
        $a = (array) $selected["storage"]["specs"]; $b = (array) $selected["motherboard"]["specs"];
        $interface = "";
        if (isset($a["Interface"])) { $interface = $a["Interface"]; }
        elseif (isset($a["Storage Interface"])) { $interface = $a["Storage Interface"]; }
        if ($interface == "" || !isset($b["Storage Interface"])) { $messages[] = "Cannot verify storage interface."; }
        else {
            $type = "";
            if (stripos($interface, "NVMe") !== false || stripos($interface, "PCIe") !== false) { $type = "NVMe"; }
            elseif (stripos($interface, "SATA") !== false) { $type = "SATA"; }
            if ($type == "" || stripos($b["Storage Interface"], $type) === false) { $messages[] = "Storage interface not verified."; }
        }
    }
    return count($messages) == 0;
}
