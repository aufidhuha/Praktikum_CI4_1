<h1>Profil <?= esc($nama) ?></h1>
<p>Kota: <?= esc($kota) ?></p>

<h3>Hobi:</h3>
<ul>
    <?php foreach ($hobi as $item): ?>
        <li><?= esc($item) ?></li>
    <?php endforeach; ?>
</ul>