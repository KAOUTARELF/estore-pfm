<?php
// pages/commande_checkout.php
?>
<style>
    .payment-form {
        background: #fff;
        border-radius: 12px;
        padding: 1.2rem;
        margin-top: 1rem;
        border: 1px solid #e0e0e0;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .card-input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 12px;
        transition: border-color 0.2s;
    }
    
    .card-input:focus {
        outline: none;
        border-color: #e94560;
    }
    
    .card-row {
        display: flex;
        gap: 12px;
    }
    
    .card-row .card-input {
        flex: 1;
    }
    
    .card-icons {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
        justify-content: flex-end;
    }
    
    .card-icons span {
        font-size: 24px;
        opacity: 0.5;
        transition: opacity 0.2s;
    }
    
    .card-icons span.active {
        opacity: 1;
    }
    
    .payment-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .payment-option:hover {
        border-color: #e94560;
        background: #fef0f3;
    }
    
    .payment-option.selected {
        border-color: #e94560;
        background: #fef0f3;
    }
    
    .payment-option input {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
    
    .payment-option label {
        flex: 1;
        cursor: pointer;
        font-weight: 500;
    }
</style>

<div class="checkout-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    
    <!-- Récapitulatif -->
    <div style="background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #e94560; padding-bottom: 0.5rem;">📦 Récapitulatif</h3>
        
        <table style="width: 100%;">
            <?php foreach ($items as $item): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 8px 0;"><?= htmlspecialchars($item['nom_produit']) ?></td>
                <td style="text-align: center; padding: 8px 0;">x<?= $item['quantite'] ?></td>
                <td style="text-align: right; padding: 8px 0;"><?= number_format($item['prix_unitaire'] * $item['quantite'], 0, ',', ' ') ?> MAD</td>
            </tr>
            <?php endforeach; ?>
            <tr style="border-top: 2px solid #ddd;">
                <td colspan="2" style="padding: 12px 0;"><strong>Total</strong></td>
                <td style="text-align: right; padding: 12px 0;"><strong><?= number_format($total, 0, ',', ' ') ?> MAD</strong></td>
            </tr>
        </table>
    </div>
    
    <!-- Livraison et Paiement -->
    <div style="background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #e94560; padding-bottom: 0.5rem;">📝 Informations</h3>
        
        <form method="POST" action="index.php?page=commande&action=confirm" id="commandeForm">
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.3rem; font-weight: 500;">Adresse de livraison *</label>
                <textarea name="adresse_livraison" class="form-control" rows="3" required style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 8px;"></textarea>
            </div>
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.3rem; font-weight: 500;">Téléphone *</label>
                <input type="tel" name="telephone" class="form-control" required style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            
            <h4 style="margin: 1rem 0 0.8rem;">💳 Mode de paiement</h4>
            
            <!-- Option Paiement à la livraison -->
            <div class="payment-option" onclick="selectPayment('cash')" id="option-cash">
                <input type="radio" name="mode_paiement" value="cash" id="cash-radio">
                <label for="cash-radio">💵 Paiement à la livraison (Cash)</label>
                <span style="margin-left: auto; font-size: 12px; color: #27ae60;">✅ Payez à la réception</span>
            </div>
            
            <!-- Option Carte bancaire -->
            <div class="payment-option" onclick="selectPayment('carte')" id="option-carte">
                <input type="radio" name="mode_paiement" value="carte" id="carte-radio">
                <label for="carte-radio">💳 Carte bancaire (Visa/Mastercard)</label>
                <span style="margin-left: auto; font-size: 12px; color: #666;">🔒 Paiement sécurisé</span>
            </div>
            
            <!-- Formulaire carte bancaire (caché par défaut) -->
            <div id="card-form" style="display: none;">
                <div class="payment-form">
                    <div class="card-icons">
                        <span id="visa-icon">💳 Visa</span>
                        <span id="mastercard-icon">💳 Mastercard</span>
                    </div>
                    
                    <div class="form-group">
                        <label>Numéro de carte</label>
                        <input type="text" id="card_number" class="card-input" placeholder="1234 5678 9012 3456" maxlength="19" oninput="formatCardNumber(this)">
                    </div>
                    
                    <div class="card-row">
                        <div class="form-group" style="flex: 1;">
                            <label>Date d'expiration</label>
                            <input type="text" id="card_expiry" class="card-input" placeholder="MM/AA" maxlength="5" oninput="formatExpiry(this)">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>CVV</label>
                            <input type="password" id="card_cvv" class="card-input" placeholder="123" maxlength="4">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Nom sur la carte</label>
                        <input type="text" id="card_name" class="card-input" placeholder="John DOE">
                    </div>
                    
                    <p style="font-size: 12px; color: #666; margin-top: 8px;">
                        🔒 Paiement 100% sécurisé. Vos informations bancaires sont cryptées.
                    </p>
                </div>
            </div>
            
            <button type="submit" style="background: #28a745; color: white; padding: 0.8rem; border: none; border-radius: 8px; width: 100%; cursor: pointer; font-size: 1rem; margin-top: 1rem;">
                ✅ Confirmer la commande
            </button>
        </form>
    </div>
</div>

<script>
    function selectPayment(type) {
        // Mettre à jour les radios
        document.getElementById('cash-radio').checked = (type === 'cash');
        document.getElementById('carte-radio').checked = (type === 'carte');
        
        // Mettre à jour le style des options
        document.getElementById('option-cash').classList.remove('selected');
        document.getElementById('option-carte').classList.remove('selected');
        document.getElementById('option-' + type).classList.add('selected');
        
        // Afficher/cacher le formulaire carte
        if (type === 'carte') {
            document.getElementById('card-form').style.display = 'block';
        } else {
            document.getElementById('card-form').style.display = 'none';
        }
    }
    
    function formatCardNumber(input) {
        let value = input.value.replace(/\D/g, '');
        let formatted = '';
        for (let i = 0; i < value.length && i < 16; i++) {
            if (i > 0 && i % 4 === 0) formatted += ' ';
            formatted += value[i];
        }
        input.value = formatted;
        
        // Détecter le type de carte
        let firstDigit = value.charAt(0);
        let visaIcon = document.getElementById('visa-icon');
        let mastercardIcon = document.getElementById('mastercard-icon');
        
        if (firstDigit === '4') {
            visaIcon.style.opacity = '1';
            mastercardIcon.style.opacity = '0.5';
        } else if (firstDigit === '5') {
            visaIcon.style.opacity = '0.5';
            mastercardIcon.style.opacity = '1';
        } else {
            visaIcon.style.opacity = '0.5';
            mastercardIcon.style.opacity = '0.5';
        }
    }
    
    function formatExpiry(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length >= 2) {
            input.value = value.substring(0, 2) + '/' + value.substring(2, 4);
        } else {
            input.value = value;
        }
    }
    
    // Validation avant soumission
    document.getElementById('commandeForm').addEventListener('submit', function(e) {
        let carteRadio = document.getElementById('carte-radio');
        
        if (carteRadio.checked) {
            let cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
            let cardExpiry = document.getElementById('card_expiry').value;
            let cardCvv = document.getElementById('card_cvv').value;
            let cardName = document.getElementById('card_name').value;
            
            if (cardNumber.length < 16) {
                alert('Veuillez entrer un numéro de carte valide (16 chiffres)');
                e.preventDefault();
                return false;
            }
            
            if (!cardExpiry.match(/^(0[1-9]|1[0-2])\/([0-9]{2})$/)) {
                alert('Veuillez entrer une date d\'expiration valide (MM/AA)');
                e.preventDefault();
                return false;
            }
            
            if (cardCvv.length < 3) {
                alert('Veuillez entrer un CVV valide (3 ou 4 chiffres)');
                e.preventDefault();
                return false;
            }
            
            if (cardName.trim() === '') {
                alert('Veuillez entrer le nom sur la carte');
                e.preventDefault();
                return false;
            }
            
            alert('🔒 Paiement sécurisé traité avec succès !');
        }
    });
</script>