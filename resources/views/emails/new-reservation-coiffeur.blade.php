<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #F59E0B; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .info-box { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #F59E0B; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Nouvelle réservation ! 🔔</h1>
        </div>
        
        <div class="content">
            <p>Bonjour <strong>{{ $reservation->coiffeur->user->prenom }}</strong>,</p>
            
            <p>Vous avez reçu une nouvelle demande de réservation.</p>
            
            <div class="info-box">
                <h3>📋 Détails de la réservation</h3>
                <p><strong>Client :</strong> {{ $reservation->client->prenom }} {{ $reservation->client->nom }}</p>
                <p><strong>Téléphone :</strong> {{ $reservation->client->telephone }}</p>
                <p><strong>Service :</strong> {{ $reservation->service->nom }}</p>
                <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($reservation->date_reservation)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
                <p><strong>Heure :</strong> {{ $reservation->heure_debut }} - {{ $reservation->heure_fin }}</p>
                <p><strong>Prix :</strong> {{ number_format($reservation->service->prix, 0, ',', ' ') }} FCFA</p>
                @if($reservation->note_client)
                <p><strong>Note du client :</strong> {{ $reservation->note_client }}</p>
                @endif
            </div>
            
            <p>Connectez-vous à votre espace pour confirmer ou refuser cette réservation.</p>
        </div>
        
        <div class="footer">
            <p>&copy; 2024 Salon Coiffure</p>
        </div>
    </div>
</body>
</html>