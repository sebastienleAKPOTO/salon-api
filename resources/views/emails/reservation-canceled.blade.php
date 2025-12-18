<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #EF4444; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #EF4444; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Réservation annulée</h1>
        </div>
        
        <div class="content">
            <p>Bonjour <strong>{{ $reservation->client->prenom }}</strong>,</p>
            
            <p>Votre réservation a été annulée.</p>
            
            <div class="info-box">
                <h3>📋 Réservation annulée</h3>
                <p><strong>Service :</strong> {{ $reservation->service->nom }}</p>
                <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($reservation->date_reservation)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
                <p><strong>Heure :</strong> {{ $reservation->heure_debut }}</p>
            </div>
            
            <p>Vous pouvez prendre un nouveau rendez-vous à tout moment sur notre plateforme.</p>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 Salon Coiffure</p>
        </div>
    </div>
</body>
</html>