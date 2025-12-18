<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4F46E5; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #4F46E5; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Réservation créée ✅</h1>
        </div>
        
        <div class="content">
            <p>Bonjour <strong>{{ $reservation->client->prenom }} {{ $reservation->client->nom }}</strong>,</p>
            
            <p>Votre réservation a été créée avec succès ! Elle est en attente de confirmation par le coiffeur.</p>
            
            <div class="info-box">
                <h3>📋 Détails de votre réservation</h3>
                <p><strong>Service :</strong> {{ $reservation->service->nom }}</p>
                <p><strong>Coiffeur :</strong> {{ $reservation->coiffeur->user->prenom }} {{ $reservation->coiffeur->user->nom }}</p>
                <p><strong>Salon :</strong> {{ $reservation->coiffeur->salon->nom }}</p>
                <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($reservation->date_reservation)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
                <p><strong>Heure :</strong> {{ $reservation->heure_debut }} - {{ $reservation->heure_fin }}</p>
                <p><strong>Prix :</strong> {{ number_format($reservation->service->prix, 0, ',', ' ') }} FCFA</p>
                <p><strong>Statut :</strong> <span style="color: orange;">En attente de confirmation</span></p>
            </div>
            
            <p>Vous recevrez un email dès que le coiffeur confirmera votre réservation.</p>
        </div>
        
        <div class="footer">
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
            <p>&copy; 2024 Salon Coiffure - Tous droits réservés</p>
        </div>
    </div>
</body>
</html>