<style>
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    @keyframes blink-red {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.25; }
    }
    @keyframes liquid {
        0%, 100% { 
            transform: translate3d(0, 0, 0) scale(1);
        }
        50% { 
            transform: translate3d(0, -6px, 0) scale(1.01);
        }
    }
    
    @media (prefers-reduced-motion: reduce) {
        @keyframes liquid {
            0%, 100% { transform: translate3d(0, 0, 0); }
        }
    }
    
    @keyframes liquid-glow {
        0%, 100% { 
            opacity: 0.6;
            filter: blur(20px);
        }
        50% { 
            opacity: 0.9;
            filter: blur(30px);
        }
    }
    
    @keyframes liquid-shimmer {
        0% { 
            background-position: -200% center;
        }
        100% { 
            background-position: 200% center;
        }
    }
    
    @media (prefers-reduced-motion: reduce) {
        @keyframes liquid-shimmer {
            0%, 100% { background-position: 0% center; }
        }
    }
    
    @keyframes liquid-morph {
        0%, 100% {
            border-radius: 24px;
        }
        50% {
            border-radius: 25px;
        }
    }
    
    @media (prefers-reduced-motion: reduce) {
        @keyframes liquid-morph {
            0%, 100% { border-radius: 24px; }
        }
    }
    
    .animated-gradient {
        background: linear-gradient(-45deg, #0a0a0f, #1a1a2e, #16213e, #0f3460);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
    }
    
    .status-good { 
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.85) 0%, rgba(139, 92, 246, 0.85) 100%);
        box-shadow: 
            0 20px 60px rgba(99, 102, 241, 0.4),
            0 0 80px rgba(99, 102, 241, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3),
            inset 0 -1px 0 rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px) saturate(150%);
        -webkit-backdrop-filter: blur(20px) saturate(150%);
        position: relative;
        overflow: hidden;
        will-change: transform;
        transform: translateZ(0);
    }
    .status-good::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            45deg,
            transparent 30%,
            rgba(255, 255, 255, 0.08) 50%,
            transparent 70%
        );
        animation: liquid-shimmer 12s ease-in-out infinite;
        pointer-events: none;
        will-change: background-position;
    }
    
    @media (prefers-reduced-motion: reduce) {
        .status-good::before {
            animation: none;
        }
    }
    .status-moderate { 
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.85) 0%, rgba(251, 113, 133, 0.85) 100%);
        box-shadow: 
            0 20px 60px rgba(236, 72, 153, 0.4),
            0 0 80px rgba(236, 72, 153, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3),
            inset 0 -1px 0 rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px) saturate(150%);
        -webkit-backdrop-filter: blur(20px) saturate(150%);
        position: relative;
        overflow: hidden;
        will-change: transform;
        transform: translateZ(0);
    }
    .status-moderate::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            45deg,
            transparent 30%,
            rgba(255, 255, 255, 0.08) 50%,
            transparent 70%
        );
        animation: liquid-shimmer 12s ease-in-out infinite;
        pointer-events: none;
        will-change: background-position;
    }
    @media (prefers-reduced-motion: reduce) {
        .status-moderate::before { animation: none; }
    }
    .status-poor { 
        background: linear-gradient(135deg, rgba(251, 146, 60, 0.85) 0%, rgba(251, 191, 36, 0.85) 100%);
        box-shadow: 
            0 20px 60px rgba(251, 146, 60, 0.4),
            0 0 80px rgba(251, 146, 60, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3),
            inset 0 -1px 0 rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px) saturate(150%);
        -webkit-backdrop-filter: blur(20px) saturate(150%);
        position: relative;
        overflow: hidden;
        will-change: transform;
        transform: translateZ(0);
    }
    .status-poor::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            45deg,
            transparent 30%,
            rgba(255, 255, 255, 0.08) 50%,
            transparent 70%
        );
        animation: liquid-shimmer 12s ease-in-out infinite;
        pointer-events: none;
        will-change: background-position;
    }
    @media (prefers-reduced-motion: reduce) {
        .status-poor::before { animation: none; }
    }
    .status-hazardous { 
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.85) 0%, rgba(220, 38, 38, 0.85) 100%);
        box-shadow: 
            0 20px 60px rgba(239, 68, 68, 0.4),
            0 0 80px rgba(239, 68, 68, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.3),
            inset 0 -1px 0 rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px) saturate(150%);
        -webkit-backdrop-filter: blur(20px) saturate(150%);
        position: relative;
        overflow: hidden;
        will-change: transform;
        transform: translateZ(0);
    }
    .status-hazardous::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            45deg,
            transparent 30%,
            rgba(255, 255, 255, 0.08) 50%,
            transparent 70%
        );
        animation: liquid-shimmer 12s ease-in-out infinite;
        pointer-events: none;
        will-change: background-position;
    }
    @media (prefers-reduced-motion: reduce) {
        .status-hazardous::before { animation: none; }
    }
    
    .glass-card {
        background: rgba(30, 30, 46, 0.6);
        backdrop-filter: blur(15px) saturate(150%);
        -webkit-backdrop-filter: blur(15px) saturate(150%);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 
            0 8px 32px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.2),
            inset 0 -1px 0 rgba(255, 255, 255, 0.05);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
        will-change: transform;
        transform: translateZ(0);
    }
    
    .glass-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255, 255, 255, 0.1),
            transparent
        );
        transition: left 0.5s;
    }
    
    .glass-card:hover::before {
        left: 100%;
    }
    
    .glass-card:hover {
        background: rgba(40, 40, 56, 0.75);
        transform: translate3d(0, -4px, 0) scale(1.01);
        box-shadow: 
            0 16px 48px rgba(0, 0, 0, 0.5),
            0 0 60px rgba(99, 102, 241, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.25),
            inset 0 -1px 0 rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
    }
    
    @media (prefers-reduced-motion: reduce) {
        .glass-card {
            transition: none;
        }
        .glass-card:hover {
            transform: none;
        }
    }
    
    .liquid-effect {
        animation: liquid 5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        position: relative;
        will-change: transform;
        transform: translateZ(0);
    }
    
    .liquid-effect::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: inherit;
        background: radial-gradient(
            circle at var(--mouse-x, 50%) var(--mouse-y, 50%),
            rgba(255, 255, 255, 0.08) 0%,
            transparent 50%
        );
        opacity: 0;
        transition: opacity 0.3s;
        pointer-events: none;
        will-change: opacity;
    }
    
    .liquid-effect:hover::after {
        opacity: 1;
    }
    
    @media (prefers-reduced-motion: reduce) {
        .liquid-effect {
            animation: none;
        }
    }
    
    .pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .7; }
    }
    
    .fade-in {
        animation: fadeIn 0.8s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    body {
        background: linear-gradient(135deg, #0a0a0f 0%, #1a1a2e 25%, #16213e 50%, #0f3460 75%, #0a0a0f 100%);
        background-size: 400% 400%;
        animation: gradient 30s ease infinite;
        min-height: 100vh;
        color: #e5e7eb;
        will-change: background-position;
    }
    
    @media (prefers-reduced-motion: reduce) {
        body {
            animation: none;
            background: #0a0a0f;
        }
    }
    
    /* Dark mode table styles */
    .dark-table thead {
        background: rgba(99, 102, 241, 0.2);
        backdrop-filter: blur(10px);
    }
    
    .dark-table tbody tr {
        border-color: rgba(255, 255, 255, 0.05);
    }
    
    .dark-table tbody tr:hover {
        background: rgba(99, 102, 241, 0.1);
    }
    
    /* Chart dark mode */
    .chart-container {
        filter: brightness(0.95) contrast(1.1);
    }
</style>

