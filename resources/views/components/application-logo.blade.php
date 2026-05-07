<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <!-- Background Circle Gradient -->
    <defs>
        <linearGradient id="iconGradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
        </linearGradient>
    </defs>
    
    <!-- Circle Background -->
    <circle cx="50" cy="50" r="48" fill="url(#iconGradient)" opacity="0.9"/>
    <circle cx="50" cy="50" r="45" fill="none" stroke="white" stroke-width="2" opacity="0.3"/>
    
    <!-- Checkmark Icon -->
    <g transform="translate(50, 50)">
        <!-- Left part of checkmark -->
        <path d="M -12 0 L -2 10" stroke="white" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        <!-- Right part of checkmark -->
        <path d="M -2 10 L 15 -8" stroke="white" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
    </g>
</svg>

