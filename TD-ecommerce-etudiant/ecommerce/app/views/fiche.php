<?php
$echapper = static fn ($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$note = max(0, min(5, (int) ($produit['note'] ?? 0)));
$prix = (float) $produit['prix'];
?>
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= $echapper($produit['nom']) ?></h2>
                    <span>Fiche produit</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <img src="<?= $echapper($produit['photo_url']) ?>" alt="<?= $echapper($produit['nom']) ?>">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= $echapper($produit['nom']) ?></h4>
                    <span class="price"><?= number_format($prix, 2, ',', ' ') ?> €</span>
                    <ul class="stars" aria-label="Note : <?= $note ?> sur 5">
                        <?php for ($etoile = 1; $etoile <= 5; $etoile++): ?>
                            <li><i class="fa fa-star<?= $etoile <= $note ? '' : '-o' ?>"></i></li>
                        <?php endfor; ?>
                    </ul>
                    <p><?= nl2br($echapper($produit['description'] ?? '')) ?></p>
                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus" aria-label="Diminuer la quantité">
                                <input type="number" step="1" min="1" name="quantity" value="1" title="Quantité" class="input-text qty text" id="quantity">
                                <input type="button" value="+" class="plus" aria-label="Augmenter la quantité">
                            </div>
                        </div>
                    </div>
                    <div class="total">
                        <h4>Total : <span id="product-total" data-price="<?= $echapper(number_format($prix, 2, '.', '')) ?>"><?= number_format($prix, 2, ',', ' ') ?> €</span></h4>
                        <div class="main-border-button"><a href="#">Ajouter au panier</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const quantityInput = document.getElementById('quantity');
    const productTotal = document.getElementById('product-total');
    const productPriceCents = Math.round(Number(productTotal.dataset.price) * 100);

    function updateProductTotal() {
        const quantity = Math.max(1, parseInt(quantityInput.value, 10) || 1);
        quantityInput.value = quantity;
        productTotal.textContent = ((productPriceCents * quantity) / 100)
            .toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    }

    quantityInput.addEventListener('input', updateProductTotal);
    quantityInput.addEventListener('change', updateProductTotal);
</script>
