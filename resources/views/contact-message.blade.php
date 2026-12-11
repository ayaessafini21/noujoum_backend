<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.5; color: #222;">
    <h2>New Contact Form Message</h2>

    <p><strong>Nom:</strong> {{ $full_name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    @if (filled($category ?? null))
        <p><strong>Categorie:</strong> {{ $category }}</p>
    @elseif (filled($other_profile ?? null))
        <p><strong>Profile:</strong> {{ $other_profile }}</p>
    @else
        <p><strong>Categorie:</strong> Aucune</p>
    @endif
    <p><strong>Message:</strong></p>
    <p>{{ $body }}</p>
</body>
</html>