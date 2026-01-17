<?php require_once 'includes/header.php'; ?>

<!-- Section: Hero -->
<section class="hero-section pt-24">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Contact</h1>
            <p class="hero-description">
                Nous sommes à votre écoute.<br>
                Contactez-nous pour toute question ou demande personnalisée.
            </p>
        </div>
    </div>
</section>

<!-- Section: Contact -->
<section class="py-24 bg-background">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-16 max-w-6xl mx-auto">
            
            <!-- Formulaire de contact -->
            <div>
                <h2 class="font-display text-3xl font-medium text-foreground mb-8">Envoyez-nous un message</h2>
                
                <form action="#" method="POST" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="firstname" class="block font-body text-sm font-medium text-foreground mb-2">Prénom</label>
                            <input type="text" id="firstname" name="firstname" required 
                                   class="w-full px-4 py-3 border border-border bg-background text-foreground focus:border-gold focus:outline-none transition-colors">
                        </div>
                        <div>
                            <label for="lastname" class="block font-body text-sm font-medium text-foreground mb-2">Nom</label>
                            <input type="text" id="lastname" name="lastname" required 
                                   class="w-full px-4 py-3 border border-border bg-background text-foreground focus:border-gold focus:outline-none transition-colors">
                        </div>
                    </div>
                    
                    <div>
                        <label for="email" class="block font-body text-sm font-medium text-foreground mb-2">Email</label>
                        <input type="email" id="email" name="email" required 
                               class="w-full px-4 py-3 border border-border bg-background text-foreground focus:border-gold focus:outline-none transition-colors">
                    </div>
                    
                    <div>
                        <label for="phone" class="block font-body text-sm font-medium text-foreground mb-2">Téléphone (optionnel)</label>
                        <input type="tel" id="phone" name="phone" 
                               class="w-full px-4 py-3 border border-border bg-background text-foreground focus:border-gold focus:outline-none transition-colors">
                    </div>
                    
                    <div>
                        <label for="subject" class="block font-body text-sm font-medium text-foreground mb-2">Sujet</label>
                        <select id="subject" name="subject" required 
                                class="w-full px-4 py-3 border border-border bg-background text-foreground focus:border-gold focus:outline-none transition-colors">
                            <option value="">Choisissez un sujet</option>
                            <option value="commande">Commande</option>
                            <option value="produit">Question sur un produit</option>
                            <option value="taille">Guide des tailles</option>
                            <option value="livraison">Livraison</option>
                            <option value="retour">Retour/Échange</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="message" class="block font-body text-sm font-medium text-foreground mb-2">Message</label>
                        <textarea id="message" name="message" rows="6" required 
                                  class="w-full px-4 py-3 border border-border bg-background text-foreground focus:border-gold focus:outline-none transition-colors resize-vertical"
                                  placeholder="Décrivez votre demande..."></textarea>
                    </div>
                    
                    <button type="submit" 
                            class="w-full font-body bg-foreground text-background hover:bg-foreground/90 tracking-widest uppercase text-xs font-semibold py-4 px-8 transition-all duration-300">
                        Envoyer le message
                    </button>
                </form>
            </div>
            
            <!-- Informations de contact -->
            <div>
                <h2 class="font-display text-3xl font-medium text-foreground mb-8">Informations de contact</h2>
                
                <div class="space-y-8">
                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-gold/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gold">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-body font-semibold text-foreground mb-1">Email</h3>
                            <p class="font-body text-muted-foreground">contact@anara.com</p>
                            <p class="font-body text-muted-foreground text-sm">Réponse sous 24h</p>
                        </div>
                    </div>
                    
                    <!-- Téléphone -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-gold/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gold">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-body font-semibold text-foreground mb-1">Téléphone</h3>
                            <p class="font-body text-muted-foreground">+33 1 23 45 67 89</p>
                            <p class="font-body text-muted-foreground text-sm">Lun-Ven 9h-18h</p>
                        </div>
                    </div>
                    
                    <!-- Adresse -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-gold/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gold">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-body font-semibold text-foreground mb-1">Showroom</h3>
                            <p class="font-body text-muted-foreground">123 Rue de la Mode<br>75001 Paris, France</p>
                            <p class="font-body text-muted-foreground text-sm">Sur rendez-vous uniquement</p>
                        </div>
                    </div>
                    
                    <!-- Réseaux sociaux -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-gold/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-gold">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-body font-semibold text-foreground mb-2">Suivez-nous</h3>
                            <div class="flex gap-3">
                                <a href="#" class="text-muted-foreground hover:text-gold transition-colors">Instagram</a>
                                <a href="#" class="text-muted-foreground hover:text-gold transition-colors">Facebook</a>
                                <a href="#" class="text-muted-foreground hover:text-gold transition-colors">Pinterest</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- FAQ -->
                <div class="mt-12 p-6 bg-muted/20 rounded-sm">
                    <h3 class="font-display text-xl font-medium text-foreground mb-4">Questions fréquentes</h3>
                    <div class="space-y-3">
                        <p class="font-body text-sm text-muted-foreground">
                            <strong>Délai de livraison :</strong> 3-7 jours ouvrés en France métropolitaine
                        </p>
                        <p class="font-body text-sm text-muted-foreground">
                            <strong>Guide des tailles :</strong> Consultez notre guide détaillé sur chaque fiche produit
                        </p>
                        <p class="font-body text-sm text-muted-foreground">
                            <strong>Retours :</strong> 30 jours pour changer d'avis, frais de retour gratuits
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>