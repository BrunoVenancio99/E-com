<?php

class FeedGenerator {

    public function generate($products) {
        $base_url = $_ENV['BASE_URL'];

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">';
        echo '<channel>';
        echo '<title>Sua Loja</title>';
        echo "<link>{$base_url}</link>";
        echo '<description>Feed de produtos</description>';

        while ($row = $products->fetch(PDO::FETCH_ASSOC)) {
            $link  = $base_url . "product.php?id_product=" . $row['id_product'];
            $image = $base_url . "img/p/" . $row['id_image'] . ".jpg";

            echo "<item>";
            echo "<g:id>{$row['id_product']}</g:id>";
            echo "<title><![CDATA[{$row['name']}]]></title>";
            echo "<description><![CDATA[" . strip_tags($row['description_short']) . "]]></description>";
            echo "<link>{$link}</link>";
            echo "<g:image_link>{$image}</g:image_link>";
            echo "<g:price>" . number_format($row['price'], 2, '.', '') . " BRL</g:price>";
            echo "<g:availability>in stock</g:availability>";
            echo "<g:condition>new</g:condition>";
            echo "<g:brand>{$row['brand']}</g:brand>";
            echo "</item>";
        }

        echo '</channel>';
        echo '</rss>';
    }
}
