<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, s-maxage=60, stale-while-revalidate=300');
require __DIR__ . '/db.php';
$pdo = db();
if ($pdo) {
    try {
        $rows = $pdo->query('SELECT id, name, description, price, category, tag, image_url FROM menu_items WHERE is_available = TRUE ORDER BY sort_order, id')->fetchAll();
        echo json_encode(['source' => 'neon', 'items' => $rows], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    } catch (Throwable $e) { error_log('Menu query failed: ' . $e->getMessage()); }
}
echo json_encode(['source' => 'fallback', 'items' => [
 ['id'=>1,'name'=>'Orange Splash','description'=>'Jeruk segar dengan rasa citrus yang cerah dan ringan.','price'=>20000,'category'=>'Jus Segar','tag'=>'Favorit','image_url'=>''],
 ['id'=>2,'name'=>'Mango Sunshine','description'=>'Mangga matang diblender segar dengan rasa tropis manis.','price'=>24000,'category'=>'Jus Segar','tag'=>'Manis tropis','image_url'=>''],
 ['id'=>3,'name'=>'Watermelon Cooler','description'=>'Semangka segar dengan rasa ringan untuk jeda siang.','price'=>20000,'category'=>'Jus Segar','tag'=>'Dingin segar','image_url'=>''],
 ['id'=>4,'name'=>'Tropical Meow','description'=>'Perpaduan mangga, jeruk, dan nanas dalam satu gelas.','price'=>28000,'category'=>'Mix Buah','tag'=>'Signature','image_url'=>''],
 ['id'=>5,'name'=>'Pink Purr','description'=>'Semangka dan stroberi dengan warna ceria dan rasa lembut.','price'=>27000,'category'=>'Mix Buah','tag'=>'Warna ceria','image_url'=>''],
 ['id'=>6,'name'=>'Green Kitty','description'=>'Apel dan jeruk nipis untuk rasa segar dengan sentuhan asam.','price'=>26000,'category'=>'Mix Buah','tag'=>'Fresh pick','image_url'=>'']
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
