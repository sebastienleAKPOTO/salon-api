<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #10B981; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #10B981; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Réservation confirmée ! 🎉</h1>
        </div>
        
        <div class="content">
            <p>Bonjour <strong>{{ $reservation->client->prenom }}</strong>,</p>
            
            <p>Excellente nouvelle ! Votre réservation a été confirmée par {{ $reservation->coiffeur->user->prenom }}.</p>
            
            <div class="info-box">
                <h3>📅 Votre rendez-vous</h3>
                <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($reservation->date_reservation)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
                <p><strong>Heure :</strong> {{ $reservation->heure_debut }}</p>
                <p><strong>Service :</strong> {{ $reservation->service->nom }}</p>
                <p><strong>Adresse :</strong> {{ $reservation->coiffeur->salon->adresse }}</p>
                <p><strong>Téléphone salon :</strong> {{ $reservation->coiffeur->salon->telephone }}</p>
            </div>
            
            <p>N'oubliez pas votre rendez-vous ! Nous vous attendons avec impatience. 😊</p>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 Salon Coiffure</p>
        </div>
    </div>
</body>
</html>