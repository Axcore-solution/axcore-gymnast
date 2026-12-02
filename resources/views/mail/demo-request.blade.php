<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; font-size: 14px; color: #1b1b18;">
    <h2>{{ __('New Gymnast demo request') }}</h2>
    <p><strong>{{ __('Name:') }}</strong> {{ $demoRequest->name }}</p>
    <p><strong>{{ __('Gym / studio:') }}</strong> {{ $demoRequest->gym_name }}</p>
    <p><strong>{{ __('Email:') }}</strong> {{ $demoRequest->email }}</p>
    <p><strong>{{ __('Phone:') }}</strong> {{ $demoRequest->phone ?: '-' }}</p>
    <p><strong>{{ __('Message:') }}</strong><br>{{ $demoRequest->message ?: '-' }}</p>
</body>
</html>
