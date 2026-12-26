<?php require 'config.php'; need();
head('Best-selling products');
echo '<section class="card">';
table(q("SELECT p.name product, COALESCE(SUM(CASE WHEN d.type='sale' THEN i.qty END),0) sold, p.stock
  FROM products p
  LEFT JOIN items i ON i.product_id=p.id
  LEFT JOIN docs d ON d.id=i.doc_id
  GROUP BY p.id, p.name, p.stock
  ORDER BY sold DESC")->fetchAll());
echo '</section>';