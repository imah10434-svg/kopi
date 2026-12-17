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
// Static fallback keeps the shop present before DATABASE_URL is configured.
echo json_encode(['source' => 'fallback', 'items' => [
 ['id'=>1,'name'=>'Kopi Susu Senja','description'=>'Espresso, susu segar, gula aren buatan sendiri.','price'=>24000,'category'=>'Kopi Susu','tag'=>'Favorit','image_url'=>'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85'],
 ['id'=>2,'name'=>'Americano','description'=>'Espresso pilihan dengan karakter bersih dan berani.','price'=>20000,'category'=>'Kopi Hitam','tag'=>'Klasik','image_url'=>'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=85'],
 ['id'=>3,'name'=>'Butterscotch Latte','description'=>'Latte lembut dengan sentuhan manis butterscotch.','price'=>28000,'category'=>'Kopi Susu','tag'=>'Baru','image_url'=>'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?auto=format&fit=crop&w=900&q=85'],
 ['id'=>4,'name'=>'Manual Brew','description'=>'Seduhan manual biji single origin pilihan hari ini.','price'=>26000,'category'=>'Manual Brew','tag'=>'Single origin','image_url'=>'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=85'],
 ['id'=>5,'name'=>'Mocha Rumah','description'=>'Paduan espresso, cokelat pekat, dan susu hangat.','price'=>27000,'category'=>'Kopi Susu','tag'=>'Manis pas','image_url'=>'https://images.unsplash.com/photo-1577590835286-1cdd24c08fd5?auto=format&fit=crop&w=900&q=85'],
 ['id'=>6,'name'=>'Cold Brew','description'=>'Diseduh dingin selama 18 jam, halus dan menyegarkan.','price'=>25000,'category'=>'Kopi Hitam','tag'=>'Dingin','image_url'=>'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=900&q=85']
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
