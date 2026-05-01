<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

<url>
<loc><?= base_url() ?></loc>
<changefreq>daily</changefreq>
<priority>1.0</priority>
</url>

<?php foreach($games as $g): ?>
<url>
<loc><?= base_url('buy/'.$g['slug']) ?></loc>
<changefreq>daily</changefreq>
<priority>0.9</priority>
</url>
<?php endforeach; ?>

<?php foreach($artikel as $a): ?>
<url>
<loc><?= base_url('articles/'.$a['slug']) ?></loc>
<changefreq>weekly</changefreq>
<priority>0.7</priority>
</url>
<?php endforeach; ?>

<?php foreach($produk as $p): ?>

<?php
$slug = 'top-up-' .
        url_title($p['brand'], '-', true) .
        '-' .
        url_title($p['nama'], '-', true);
?>

<url>
<loc><?= base_url('top-up/'.$slug) ?></loc>
<changefreq>weekly</changefreq>
<priority>0.8</priority>
</url>

<?php endforeach; ?>

</urlset>