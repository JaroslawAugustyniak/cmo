<?php

/**
 * Template Name: Portal e-rejestracja
 * 
 * 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package K5
 */
global $page;

get_header(); 
?>
<style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        
        #iframe-container {
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        #external-frame {
            width: 100%;
            border: none;
            min-height: 600px;
            transition: height 0.3s ease;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
    <div class="loading" id="loading-text">Ładowanie strony...</div>
    <div id="iframe-container">
        <iframe 
            id="external-frame"
            src="https://erejestracja.centrumogrodowa.pl/"
            title="Portal Centrum Ogrodowa"
            onload="adjustIframeHeight()"
            onerror="handleError()">
        </iframe>
    </div>

    <script>
        function adjustIframeHeight() {
            const iframe = document.getElementById('external-frame');
            const loadingText = document.getElementById('loading-text');
            
            // Ukryj tekst ładowania
            loadingText.style.display = 'none';
            
            try {
                // Próba dostosowania wysokości do zawartości
                // Uwaga: to może nie działać ze względu na CORS policy
                const iframeDocument = iframe.contentDocument || iframe.contentWindow.document;
                const height = iframeDocument.body.scrollHeight;
                iframe.style.height = height + 'px';
            } catch (e) {
                // Jeśli nie można uzyskać dostępu do zawartości (CORS),
                // ustaw wysokość na podstawie okna przeglądarki
                iframe.style.height = (window.innerHeight - 100) + 'px';
                console.log('Nie można dostosować wysokości ze względu na politykę CORS');
            }
        }
        
        function handleError() {
            const loadingText = document.getElementById('loading-text');
            loadingText.innerHTML = 'Błąd podczas ładowania strony. Sprawdź połączenie internetowe.';
            loadingText.style.color = 'red';
        }
        
        // Alternatywne rozwiązanie - dostosowanie do wysokości okna
        window.addEventListener('resize', function() {
            const iframe = document.getElementById('external-frame');
            if (iframe.style.height === (window.innerHeight - 100) + 'px') {
                iframe.style.height = (window.innerHeight - 100) + 'px';
            }
        });
        
        // Dodatkowa próba dostosowania wysokości po pełnym załadowaniu
        window.addEventListener('load', function() {
            setTimeout(adjustIframeHeight, 1000);
        });
    </script>


<?php
get_footer();
