<p><strong>Nom:</strong> {{ $data['name'] }}</p>
<p><strong>Email:</strong> {{ $data['email'] }}</p>
@if (!empty($data['subject']))
    <p><strong>Sujet:</strong> {{ $data['subject'] }}</p>
@endif
<hr>
<p style="white-space: pre-line;">{{ $data['message'] }}</p>


