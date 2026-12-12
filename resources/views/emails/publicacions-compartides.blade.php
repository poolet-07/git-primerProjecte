<p>S'han compartit les publicacions científiques següents:</p>

<ul>
    @foreach ($publicacions as $publicacio)
        <li>
            <strong>{{ $publicacio->titol }}</strong><br>
            Autor: {{ $publicacio->autor }}<br>
            Revista: {{ $publicacio->revista }}<br>
            Any: {{ $publicacio->any }}<br>
            Enllaç: <a href="{{ $publicacio->url }}">{{ $publicacio->url }}</a>
        </li>
    @endforeach
</ul>
