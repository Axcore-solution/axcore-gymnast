<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; font-size: 14px; color: #1b1b18;">
    <h2>New Gymnast free trial</h2>
    <p><strong>Product:</strong> Gymnast</p>
    <p><strong>Gym:</strong> {{ $organization->name }}</p>
    <p><strong>Owner:</strong> {{ $ownerName }}</p>
    <p><strong>Email:</strong> {{ $ownerEmail }}</p>
    <p><strong>Phone:</strong> {{ $organization->phone ?: '-' }}</p>
    <p><strong>Country:</strong> {{ $country ?: '-' }} ({{ $organization->currency }})</p>
</body>
</html>
