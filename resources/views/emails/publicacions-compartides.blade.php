<p>Se han compartido las siguientes publicaciones científicas:</p>

<ul>
    @foreach ($publicacions as $publicacio)
        <li>
            <strong>{{ $publicacio->titol }}</strong><br>
            Autor: {{ $publicacio->autor }}<br>
            Revista: {{ $publicacio->revista }}<br>
            Año: {{ $publicacio->any }}<br>
            Enlace: <a href="{{ $publicacio->url }}">{{ $publicacio->url }}</a>
        </li>
    @endforeach
</ul>
