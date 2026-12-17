<section style="max-width:1280px;margin:0 auto;padding:40px 40px 24px">
<div style="font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:#6B6358;margin-bottom:24px">
    <a href="/">Accueil</a> &nbsp;/&nbsp; <span style="color:#1F1B16;font-weight:700">Produits</span>
</div><h1 style="font-family:'Fraunces',Georgia,serif;font-size:64px;font-weight:400;margin:0 0 28px">
<?= htmlspecialchars($titre_page) ?></h1><div style="display:flex;flex-wrap:wrap;gap:12px 28px;border-bottom:1.5px solid #1F1B16;padding-bottom:24px">
<a href="/produits" style="font-weight:700;color:<?= $active===null?'#B4472B':'#1F1B16' ?>">Tout</a><?php foreach ($categories as $cat): ?>
<a href="/categorie/<?= (int)$cat['id'] ?>" style="font-weight:700;color:<?= $active===(int)$cat['id']?'#B4472B':'#1F1B16' ?>">
<?= htmlspecialchars($cat['nom']) ?></a><?php endforeach; ?></div></section><section style="max-width:1280px;margin:0 auto;padding:32px 40px 64px">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(260px,100%),1fr));gap:28px"><?php if (!$produits): ?>
<p>Aucun produit pour le moment.</p><?php endif; ?><?php foreach ($produits as $prod): ?><a href="/produit/<?= (int)$prod['id'] ?>" style="display:flex;flex-direction:column;gap:12px;<?= ($loopIndex++%3===1)?'margin-top:56px':'' ?>"><img src="/<?= htmlspecialchars($prod['photo']) ?>" alt="<?= htmlspecialchars($prod['nom']) ?>" style="width:100%;aspect-ratio:370/390;object-fit:cover;border-radius:6px">
<span style="display:flex;justify-content:space-between;gap:12px"><span style="font-family:'Fraunces',Georgia,serif;font-size:24px">
    
<?= htmlspecialchars($prod['nom']) ?></span><span style="font-weight:700">$<?= number_format($prod['prix'],2,'.','') ?>
</span></span></a><?php endforeach; ?></div></section>