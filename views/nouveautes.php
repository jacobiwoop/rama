<?php require_once 'includes/header.php'; ?>

<!-- Section: Hero -->
<section class="hero-section pt-24">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Nouveautés</h1>
            <p class="hero-description">
                Découvrez les dernières créations ANARA.<br>
                Mode africaine moderne, tendance et intemporelle.
            </p>
        </div>
    </div>
</section>

<!-- Section: Filtres et Navigation Produits -->
<section class="products-section">
    <div class="container">
        <div class="products-header">
            <div class="filters-left">
                <button class="filters-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46"/>
                    </svg>
                    Filtres
                </button>
                <span class="products-count">6 produits</span>
            </div>
            <div class="view-options">
                <button class="view-btn active" aria-label="Vue grille">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                    </svg>
                </button>
                <button class="view-btn" aria-label="Vue liste">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"/>
                        <line x1="8" y1="12" x2="21" y2="12"/>
                        <line x1="8" y1="18" x2="21" y2="18"/>
                        <line x1="3" y1="6" x2="3.01" y2="6"/>
                        <line x1="3" y1="12" x2="3.01" y2="12"/>
                        <line x1="3" y1="18" x2="3.01" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Grille de produits -->
        <div class="products-grid">
            
            <!-- Produit 1 -->
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/enssemble.jpg" alt="Ensemble Révolution Wax" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">NOUVEAU</span>
                        <span class="badge badge-discount">-25%</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Ensemble Révolution Wax</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                        </div>
                        <span class="rating-count">(24)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">189€</span>
                        <span class="price-original">252€</span>
                    </div>
                </div>
            </div>

            <!-- Produit 2 -->
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/abaya.jpg" alt="Abaya Future Classic" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">NOUVEAU</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Abaya Future Classic</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star">★</span>
                        </div>
                        <span class="rating-count">(18)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">215€</span>
                    </div>
                </div>
            </div>

            <!-- Produit 3 -->
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/pagne.jpg" alt="Robe Pagne Digital" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">NOUVEAU</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Robe Pagne Digital</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                        </div>
                        <span class="rating-count">(31)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">175€</span>
                    </div>
                </div>
            </div>

            <!-- Produit 4 -->
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/enssemble.jpg" alt="Ensemble Neo-Bogolan" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">NOUVEAU</span>
                        <span class="badge badge-discount">-15%</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Ensemble Neo-Bogolan</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star">★</span>
                        </div>
                        <span class="rating-count">(12)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">255€</span>
                        <span class="price-original">300€</span>
                    </div>
                </div>
            </div>

            <!-- Produit 5 -->
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/abaya.jpg" alt="Abaya Minimaliste" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">NOUVEAU</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Abaya Minimaliste</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                        </div>
                        <span class="rating-count">(27)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">195€</span>
                    </div>
                </div>
            </div>

            <!-- Produit 6 -->
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/pagne.jpg" alt="Robe Kente Fusion" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">NOUVEAU</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Robe Kente Fusion</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star">★</span>
                        </div>
                        <span class="rating-count">(15)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">165€</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>