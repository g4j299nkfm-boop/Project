<?php
// SELECT + while + arrays: DB Connection Part 2.
// JSON is an extra bridge to the existing JavaScript interface.
require_once __DIR__ . "/db.php";
$catalogue = array();
$meta = array();
$raw = file_get_contents(__DIR__ . "/catalogue.json");
$cached = json_decode($raw, true);
if (is_array($cached)) {
    foreach ($cached as $item) {
        $meta[$item["id"]] = $item;
        $catalogue[] = $item;
    }
}
$usingDatabase = false;
if ($conn) {
    $stmt = "SELECT p.*, c.name AS category_name FROM products p
             JOIN categories c ON p.category_id = c.id
             WHERE p.is_active = 1 AND c.is_active = 1 ORDER BY p.id";
    $result = mysqli_query($conn, $stmt);
    if ($result) {
        $catalogue = array();
        $positions = array();
        while ($row = mysqli_fetch_array($result)) {
            $id = (int) $row["id"];
            $item = array("brand" => "", "subcategory" => $row["category_name"],
                "emoji" => "📦", "image" => "", "source" => "", "specs" => array());
            if (isset($meta[$id]) && $meta[$id]["sku"] == $row["sku"]) {
                $item = $meta[$id];
            }
            $item["id"] = $id;
            $item["category_id"] = (int) $row["category_id"];
            $item["sku"] = $row["sku"];
            $item["name"] = $row["name"];
            $item["category"] = $row["category_name"];
            $parts = explode("Source:", (string) $row["description"], 2);
            $item["description"] = trim($parts[0]);
            if (isset($parts[1])) { $item["source"] = trim($parts[1]); }
            $item["price"] = (float) $row["price"];
            $item["stock"] = (int) $row["stock"];
            if ($item["brand"] == "") {
                $words = explode(" ", $item["name"]);
                $item["brand"] = $words[0];
            }
            $item["specs"] = array();
            $positions[$id] = count($catalogue);
            $catalogue[] = $item;
        }
        $usingDatabase = true;
        $stmt = "SELECT product_id, image_path FROM product_images
                 ORDER BY is_primary DESC, sort_order, id";
        $result = mysqli_query($conn, $stmt);
        $imageFound = array();
        if ($result) {
            while ($row = mysqli_fetch_array($result)) {
                $id = $row["product_id"];
                if (isset($positions[$id]) && !isset($imageFound[$id])) {
                    $i = $positions[$id];
                    $image = $catalogue[$i]["image"];
                    if ($image == "" || !is_file(__DIR__ . "/" . $image)) {
                        $catalogue[$i]["image"] = $row["image_path"];
                    }
                    $imageFound[$id] = true;
                }
            }
        }
        $stmt = "SELECT v.product_id, d.spec_name, v.spec_value
                 FROM product_spec_values v JOIN spec_definitions d
                 ON v.spec_definition_id = d.id";
        $result = mysqli_query($conn, $stmt);
        if ($result) {
            while ($row = mysqli_fetch_array($result)) {
                $id = $row["product_id"];
                if (isset($positions[$id])) {
                    $i = $positions[$id];
                    $catalogue[$i]["specs"][$row["spec_name"]] = $row["spec_value"];
                }
            }
        } else {
            $usingDatabase = false;
            $db_error = "Could not read product specifications.";
        }
    } else {
        $db_error = "Could not read products. Check the SQL import.";
    }
}
// JavaScript expects specs to be objects, including when empty.
foreach ($catalogue as $i => $item) {
    if (count($item["specs"]) == 0) { $catalogue[$i]["specs"] = new stdClass(); }
}
