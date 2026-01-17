<?php require_once 'includes/header.php'; ?>

<!-- Section: 404 Error -->
<section class="min-h-screen flex items-center justify-center bg-background">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <!-- Logo décoratif -->
            <div class="mb-8">
                <span class="inline-block text-6xl md:text-8xl font-display text-gold opacity-50">404</span>
            </div>
            
            <!-- Titre -->
            <h1 class="font-display text-3xl md:text-4xl font-medium text-foreground mb-6">
                Page non trouvée
            </h1>
            
            <!-- Description -->
            <p class="font-body text-lg text-muted-foreground mb-8 max-w-lg mx-auto">
                Désolé, la page que vous recherchez n'existe pas ou a été déplacée. 
                Découvrez plutôt nos magnifiques collections.
            </p>
            
            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="inline-flex items-center justify-center gap-2 font-body bg-foreground text-background hover:bg-foreground/90 rounded-none tracking-widest uppercase text-xs font-semibold py-4 px-8 transition-all duration-300">
                    Retour à l'accueil
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
                
                <a href="/ensembles" class="inline-flex items-center justify-center gap-2 font-body bg-transparent border-2 border-foreground/30 text-foreground hover:border-foreground hover:bg-foreground/5 rounded-none tracking-widest uppercase text-xs font-semibold py-4 px-8 transition-all duration-300">
                    Voir nos ensembles
                </a>
            </div>
            
            <!-- Suggestions de navigation -->
            <div class="mt-12 pt-8 border-t border-border">
                <p class="font-body text-sm text-muted-foreground mb-4">
                    Ou explorez nos collections :
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="/abayas" class="font-body text-sm text-gold hover:text-gold/80 transition-colors">Abayas</a>
                    <span class="text-muted-foreground">•</span>
                    <a href="/robes-pagne" class="font-body text-sm text-gold hover:text-gold/80 transition-colors">Robes Pagne</a>
                    <span class="text-muted-foreground">•</span>
                    <a href="/ensembles" class="font-body text-sm text-gold hover:text-gold/80 transition-colors">Ensembles</a>
                    <span class="text-muted-foreground">•</span>
                    <a href="/nouveautes" class="font-body text-sm text-gold hover:text-gold/80 transition-colors">Nouveautés</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>