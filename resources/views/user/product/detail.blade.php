<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Produk - IwakMart</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Auth Script -->
    <script src="/js/auth.js"></script>
    <script src="/js/image-utils.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.4/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.4/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.4/firebase-firestore-compat.js"></script>
    <script src="/js/realtime-chat.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #E3F2FD 0%, #F0F8FF 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Top Navigation Overlay (Flutter style) */
        .top-nav-overlay {
            position: absolute;
            top: 16px;
            left: 0;
            width: 100%;
            padding: 0 16px;
            display: flex;
            justify-content: space-between;
            z-index: 10;
        }

        .overlay-btn {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .overlay-btn:hover {
            background: rgba(0, 0, 0, 0.5);
            transform: translateY(-2px);
        }

        .overlay-actions {
            display: flex;
            gap: 8px;
        }

        /* Desktop Header */
        .desktop-header {
            background: linear-gradient(135deg, #1565C0 0%, #0D47A1 50%, #002171 100%);
            padding: 24px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 100;
            display: none;
            color: white;
        }
        
        .desktop-header .header-content {
            display: flex;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .back-btn-desktop {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            width: 36px;
            height: 36px;
            border-radius: 12px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            padding: 0;
            margin-right: 8px;
        }
        .back-btn-desktop:hover {
            background: rgba(255, 255, 255, 0.25);
        }
        .header-title-desktop {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            margin-left: 8px;
            padding: 0;
            border-left: none;
        }

        /* Desktop Layout Override */
        @media (min-width: 1025px) {
            .desktop-header {
                display: block;
            }
            .product-detail {
                display: grid !important;
                grid-template-columns: 500px 1fr;
                gap: 40px;
                background: transparent !important;
                box-shadow: none !important;
                margin-top: 40px !important;
            }
            .product-images {
                border-radius: 20px !important;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                max-height: none !important;
            }
            .product-info {
                border-radius: 20px !important;
                margin-top: 0 !important;
                padding: 40px !important;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                background: white;
            }
            .top-nav-overlay {
                position: absolute;
                top: 20px;
                right: 20px;
                left: auto;
                width: auto;
                padding: 0;
            }
            .top-nav-overlay .overlay-btn.back {
                display: none;
            }
        }

        /* Product Detail */
        .product-detail {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 20px;
        }

        .extended-info {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            padding: 30px;
        }

        @media (max-width: 480px) {
            .extended-info {
                padding: 24px 16px;
                border-radius: 20px;
                margin-top: 16px;
            }
        }

        .product-images {
            position: relative;
            aspect-ratio: 1 / 1;
            max-height: 500px;
            background: #f5f5f5;
            overflow: hidden;
            border-radius: 20px 20px 0 0;
        }

        .image-carousel {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: none;
            transition: transform 0.3s ease;
        }

        .product-image.active {
            display: block;
        }

        .product-image:hover {
            transform: scale(1.05);
        }

        .image-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 10;
        }

        .indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .indicator:hover {
            background: rgba(255, 255, 255, 0.7);
            transform: scale(1.2);
        }

        .indicator.active {
            background: white;
            width: 24px;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        /* Image navigation arrows for desktop */
        .image-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 10;
            opacity: 0;
            pointer-events: none;
        }

        .product-images:hover .image-nav {
            opacity: 1;
            pointer-events: auto;
        }

        .image-nav:hover {
            background: rgba(0, 0, 0, 0.7);
            transform: translateY(-50%) scale(1.1);
        }

        .image-nav.prev {
            left: 20px;
        }

        .image-nav.next {
            right: 20px;
        }

        /* Touch indicator for mobile */
        .touch-indicator {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            z-index: 10;
            display: none;
        }

        /* Animation for touch indicator */
        @keyframes fadeInOut {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        /* Tablet and larger: show navigation arrows */
        @media (min-width: 768px) {
            .touch-indicator {
                display: none !important;
            }

            .image-nav {
                display: flex !important;
            }
        }

        .product-info {
            padding: 30px;
            background: white;
            border-radius: 32px 32px 0 0;
            margin-top: -32px;
            position: relative;
            z-index: 2;
        }

        .product-category {
            display: inline-flex;
            align-items: center;
            background: rgba(25, 118, 210, 0.1);
            color: #1976D2;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .product-title {
            font-size: 28px;
            font-weight: 700;
            color: #0D47A1;
            margin-bottom: 16px;
            line-height: 1.3;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .rating-stars {
            display: flex;
            gap: 2px;
        }

        .star {
            color: #FFD700;
            font-size: 16px;
        }

        .rating-text {
            color: #666;
            font-size: 14px;
        }

        .price-section {
            background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
        }

        .price-label {
            color: #2E7D32;
            font-size: 12px;
            margin-bottom: 2px;
            font-weight: 500;
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            color: #2E7D32;
        }

        .seller-info {
            background: #F8FBFF;
            padding: 12px 16px;
            border-radius: 16px;
            border: 1px solid rgba(25, 118, 210, 0.2);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .seller-info:hover {
            background: #E3F2FD;
        }

        .seller-icon {
            background: rgba(25, 118, 210, 0.1);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1976D2;
            font-size: 20px;
            margin-right: 14px;
            overflow: hidden;
            border: 2px solid rgba(25, 118, 210, 0.1);
        }

        .seller-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .seller-details h3 {
            color: #0D47A1;
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .seller-details p {
            color: #888;
            font-size: 11px;
            font-weight: 500;
            margin: 0 0 2px 0;
        }



        /* Collapsible Sections (Specs, Desc, Reviews) */
        .collapsible-section {
            background: white;
            padding: 16px;
            border-radius: 16px;
            border: 1px solid rgba(25, 118, 210, 0.2);
            box-shadow: 0 4px 12px rgba(96, 125, 139, 0.08);
            margin-bottom: 24px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .section-header-row {
            display: flex;
            align-items: center;
        }

        .section-icon-bg {
            background: rgba(25, 118, 210, 0.1);
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
        }

        .collapsible-section h3 {
            color: #0D47A1;
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .toggle-icon {
            color: #607D8B;
            transition: transform 0.2s;
        }

        .collapsible-content {
            display: none;
            overflow: hidden;
            border-top: 1px solid rgba(25, 118, 210, 0.05);
            margin-top: 16px;
            padding-top: 16px;
            cursor: default;
        }

        .description {
            color: #455a64;
            font-size: 13px;
            line-height: 1.6;
        }

        .spec-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            background: white;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid rgba(25, 118, 210, 0.05);
            align-items: center;
        }

        .review-card {
            background: white;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid rgba(25, 118, 210, 0.05);
            margin-bottom: 12px;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reviewer-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e3f2fd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1976d2;
            font-weight: bold;
            font-size: 14px;
            overflow: hidden;
        }
        
        .reviewer-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .reviewer-name {
            font-weight: 600;
            color: #0D47A1;
            font-size: 14px;
        }

        .review-date {
            font-size: 11px;
            color: #90A4AE;
            margin-top: 2px;
        }

        .review-stars {
            display: flex;
            gap: 2px;
            color: #FFD700;
            font-size: 12px;
        }

        .review-content {
            color: #455a64;
            font-size: 13px;
            line-height: 1.5;
        }

        .spec-label {
            color: #666;
            font-size: 14px;
            min-width: 120px;
        }

        .spec-value {
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .spec-value.highlight {
            color: #1976D2;
        }

        .stock-info {
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stock-info.available {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .stock-info.unavailable {
            background: #FFEBEE;
            color: #E53935;
        }

        .quantity-section {
            background: #F8FBFF;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid rgba(25, 118, 210, 0.2);
            margin-bottom: 24px;
        }

        .quantity-section h3 {
            color: #0D47A1;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .quantity-btn {
            background: #1976D2;
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .quantity-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .quantity-btn:hover:not(:disabled) {
            background: #0D47A1;
            transform: translateY(-2px);
        }

        .quantity-display {
            background: white;
            padding: 8px 20px;
            border-radius: 12px;
            border: 1px solid rgba(25, 118, 210, 0.2);
            font-weight: 600;
            color: #0D47A1;
        }

        .stock-available {
            color: #666;
            font-size: 14px;
            margin-left: auto;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .chat-seller-btn {
            flex: 1;
            min-width: 112px;
            background: linear-gradient(135deg, #1976D2 0%, #0D47A1 100%);
            color: white;
            border: none;
            padding: 16px 12px;
            border-radius: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(25, 118, 210, 0.4);
        }

        .chat-seller-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 118, 210, 0.5);
        }

        .chat-seller-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .add-to-cart-btn {
            flex: 3;
            background: linear-gradient(135deg, #1976D2 0%, #0D47A1 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(25, 118, 210, 0.4);
        }

        .add-to-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 118, 210, 0.5);
        }

        .add-to-cart-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .quick-buy-btn {
            flex: 2;
            background: linear-gradient(135deg, #26A69A 0%, #00796B 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 121, 107, 0.4);
        }

        .quick-buy-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 121, 107, 0.5);
        }

        .quick-buy-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .related-section {
            margin-top: 24px;
            background: white;
            border-radius: 16px;
            padding: 16px;
            border: 1px solid rgba(0, 0, 0, 0.06);
        }

        .related-section h3 {
            margin: 0 0 12px;
            color: #0D47A1;
            font-size: 18px;
        }

        .related-grid {
            display: flex;
            overflow-x: auto;
            gap: 16px;
            padding-bottom: 12px;
            scrollbar-width: none; /* Hide scrollbar */
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
        }

        .related-grid::-webkit-scrollbar {
            display: none;
        }

        .scroll-arrow-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 1px solid #e9eef5;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            color: #1976D2;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.2s ease;
        }

        .scroll-arrow-btn:hover {
            background: #1976D2;
            color: white;
            box-shadow: 0 6px 16px rgba(25, 118, 210, 0.3);
        }

        #scrollLeftBtn {
            left: -15px;
        }

        #scrollRightBtn {
            right: -15px;
        }

        @media (max-width: 768px) {
            .scroll-arrow-btn {
                display: none; /* Mobile users swipe */
            }
            .related-grid {
                scrollbar-width: thin;
            }
            .related-grid::-webkit-scrollbar {
                display: block;
                height: 4px;
            }
            .related-grid::-webkit-scrollbar-thumb {
                background: rgba(25, 118, 210, 0.3);
                border-radius: 4px;
            }
        }

        .related-card {
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            flex: 0 0 160px; /* Single horizontal row */
        }

        .related-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .related-image-container {
            position: relative;
            height: 180px;
            overflow: hidden;
            background: #f4f8ff;
        }

        .related-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }

        .fish-type-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            padding: 4px 8px;
            background: #1976D2;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            z-index: 2;
        }

        .related-body {
            padding: 12px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .related-name {
            font-size: 13px;
            font-weight: 700;
            color: #0D47A1;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .related-price-container {
            display: inline-block;
            padding: 4px 8px;
            background: #E8F5E8;
            border-radius: 6px;
            margin-top: auto;
            align-self: flex-start;
        }

        .related-price {
            color: #2E7D32;
            font-size: 12px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
        }

        /* Loading */
        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 200px;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #1976D2;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Snackbar */
        .snackbar {
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: #333;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .snackbar.show {
            opacity: 1;
            visibility: visible;
        }

        .snackbar.success {
            background: #4CAF50;
        }

        .snackbar.error {
            background: #f44336;
        }

        .variant-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1100;
            padding: 16px;
        }

        .variant-modal.show {
            display: flex;
        }

        .variant-modal-content {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .variant-modal-header {
            padding: 16px 18px;
            background: linear-gradient(135deg, #1976D2 0%, #0D47A1 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .variant-modal-title {
            font-size: 16px;
            font-weight: 700;
        }

        .variant-modal-close {
            border: none;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            cursor: pointer;
        }

        .variant-modal-body {
            padding: 16px 18px;
        }

        .variant-modal-subtitle {
            color: #4f5d75;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .variant-options {
            display: grid;
            gap: 10px;
        }

        .variant-option {
            border: 1px solid #d8e2ef;
            border-radius: 12px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .variant-option:hover {
            border-color: #1976D2;
            background: #f5f9ff;
        }

        .variant-option.selected {
            border-color: #1976D2;
            background: #e9f3ff;
            box-shadow: inset 0 0 0 1px rgba(25, 118, 210, 0.2);
        }

        .variant-option.disabled {
            opacity: 0.55;
            cursor: not-allowed;
            background: #f8f8f8;
        }

        .variant-name {
            font-weight: 700;
            color: #0D47A1;
            text-transform: capitalize;
        }

        .variant-meta {
            font-size: 12px;
            color: #5f6f86;
        }

        .variant-price {
            font-weight: 700;
            color: #2E7D32;
            font-size: 14px;
        }

        .variant-modal-footer {
            padding: 12px 18px 18px;
            display: flex;
            gap: 10px;
        }

        .variant-btn {
            flex: 1;
            border: none;
            border-radius: 10px;
            padding: 12px;
            cursor: pointer;
            font-weight: 600;
        }

        .variant-btn.cancel {
            background: #eef2f7;
            color: #4f5d75;
        }

        .variant-btn.confirm {
            background: linear-gradient(135deg, #1976D2 0%, #0D47A1 100%);
            color: #fff;
            border: none;
        }

        /* Success Modal */
        .success-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1100;
            padding: 20px;
        }

        .success-modal.show {
            display: flex;
            animation: modalPopIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        .success-modal-content {
            background: white;
            padding: 20px 20px 16px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.2);
            max-width: 340px;
            width: 100%;
        }

        .success-icon-container {
            width: 68px;
            height: 68px;
            background: linear-gradient(135deg, #43A047, #2E7D32);
            border-radius: 50%;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            box-shadow: 0 8px 16px rgba(46, 125, 50, 0.2);
        }

        .success-title {
            margin: 0 0 8px;
            color: #0D47A1;
            font-size: 20px;
            font-weight: 700;
        }

        .success-subtitle {
            color: #607D8B;
            margin: 0 0 24px;
            font-size: 14px;
            line-height: 1.4;
        }

        .success-btn-primary {
            background: #1976D2;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            width: 100%;
            margin-bottom: 12px;
            transition: all 0.2s;
        }

        .success-btn-primary:hover {
            background: #1565C0;
        }

        .success-btn-secondary {
            background: transparent;
            color: #1976D2;
            border: 1px solid rgba(25, 118, 210, 0.5);
            padding: 14px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
            width: 100%;
            transition: all 0.2s;
        }

        .success-btn-secondary:hover {
            background: rgba(25, 118, 210, 0.05);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .container {
                padding: 15px;
            }

            .product-images {
                max-height: 400px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .product-images {
                max-height: 350px;
                border-radius: 16px 16px 0 0;
            }

            .product-info {
                padding: 20px;
            }

            .product-title {
                font-size: 22px;
                line-height: 1.2;
            }

            .price {
                font-size: 24px;
            }

            .action-buttons {
                padding: 16px;
                gap: 10px;
            }

            .header-content {
                padding: 0 15px;
            }

            .header-title {
                font-size: 20px;
            }

            .back-btn {
                padding: 10px 12px;
                font-size: 14px;
            }

            .seller-info, .specs-section, .quantity-section, .store-address-section {
                padding: 16px;
                margin-bottom: 20px;
            }

            .spec-row {
                flex-direction: column;
                margin-bottom: 8px;
            }

            .spec-label {
                min-width: auto;
                font-weight: 600;
                margin-bottom: 4px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0;
            }

            .product-detail {
                margin-top: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .product-images {
                height: 100vw;
                max-height: none;
                border-radius: 0;
            }

            .product-info {
                padding: 24px 16px;
                border-radius: 32px 32px 0 0;
                margin-top: -32px;
            }

            .product-title {
                font-size: 20px;
                margin-bottom: 12px;
            }

            .price {
                font-size: 22px;
            }

            .price-section {
                padding: 16px;
                margin-bottom: 20px;
            }

            .action-buttons {
                padding: 12px;
                gap: 8px;
            }

            .chat-seller-btn {
                min-width: 48px;
                padding: 14px 10px;
                font-size: 14px;
            }

            .chat-seller-btn span {
                display: none;
            }

            .add-to-cart-btn {
                padding: 14px;
                font-size: 14px;
            }

            .quick-buy-btn {
                padding: 14px;
                font-size: 14px;
            }

            .header-content {
                padding: 0 12px;
            }

            .header-title {
                font-size: 18px;
            }

            .back-btn {
                padding: 8px 10px;
                font-size: 13px;
            }

            .action-btn {
                padding: 8px;
                width: 36px;
                height: 36px;
            }

            /* Show touch indicator on mobile */
            .touch-indicator {
                display: block;
                animation: fadeInOut 3s ease-in-out infinite;
            }

            /* Hide navigation arrows on small screens */
            .image-nav {
                display: none;
            }

            .seller-info, .specs-section, .quantity-section, .store-address-section {
                padding: 12px;
                margin-bottom: 16px;
            }

            .quantity-controls {
                gap: 12px;
            }

            .quantity-btn {
                width: 36px;
                height: 36px;
            }

            .image-indicators {
                bottom: 12px;
            }

            .indicator {
                width: 6px;
                height: 6px;
            }

            .indicator.active {
                width: 20px;
            }

            .image-nav {
                display: none;
            }

            .touch-indicator {
                display: block;
            }
        }

        @media (max-width: 360px) {


            .product-title {
                font-size: 18px;
            }

            .price {
                font-size: 20px;
            }

            .header-title {
                font-size: 16px;
            }

            .seller-info, .specs-section, .quantity-section, .store-address-section {
                padding: 10px;
            }
        }


    </style>
</head>
<body>


    <!-- Desktop Header -->
    <div class="desktop-header">
        <div class="header-content">
            <button class="back-btn-desktop" onclick="goBack()" title="Kembali">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-title-desktop">Detail Produk</div>
        </div>
    </div>

    <div class="content-wrapper">
        <div class="container">
            <!-- Loading State -->
            <div id="loadingState" class="loading">
                <div class="spinner"></div>
            </div>

            <!-- Product Detail -->
            <div id="productDetail" class="product-detail" style="display: none;">
                <!-- Product Images -->
                <div class="product-images">
                    <div class="top-nav-overlay">
                        <button class="overlay-btn back" onclick="goBack()">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <div class="overlay-actions">
                            <button class="overlay-btn" onclick="toggleFavorite()">
                                <i class="fas fa-heart" id="favoriteIcon"></i>
                            </button>
                            <button class="overlay-btn" onclick="shareProduct()">
                                <i class="fas fa-share"></i>
                            </button>
                        </div>
                    </div>
                    <div class="image-carousel" id="imageCarousel">
                        <!-- Images will be dynamically loaded -->
                    </div>
                    <div class="image-indicators" id="imageIndicators">
                        <!-- Indicators will be dynamically loaded -->
                    </div>
                </div>

                <!-- Product Info -->
                <div class="product-info">
                    <!-- Product Header -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                        <div style="flex: 1;">
                            <div class="product-category" id="productCategory"></div>
                            <h1 class="product-title" id="productTitle" style="font-size: 24px; margin-bottom: 0;"></h1>
                        </div>
                        <div class="product-rating" id="productRating" style="margin-left: 16px; background: rgba(255, 193, 7, 0.1); padding: 8px 12px; border-radius: 16px; margin-bottom: 0;"></div>
                    </div>

                    <!-- Price -->
                    <div class="price-section">
                        <i class="fas fa-tag" style="color: #4CAF50; font-size: 20px; margin-right: 12px;"></i>
                        <div>
                            <div class="price-label" id="productPriceLabel">Harga per kg</div>
                            <div class="price" id="productPrice"></div>
                        </div>
                    </div>

                    <!-- Seller Info -->
                    <div class="seller-info" onclick="if(window.currentSellerId) window.location.href='/seller/'+window.currentSellerId">
                        <div class="seller-icon" id="sellerAvatarContainer">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="seller-details" style="flex: 1;">
                            <p>Penjual</p>
                            <h3 id="sellerName"></h3>
                            <p id="sellerPhone" style="display: none;"></p>
                        </div>
                        <i class="fas fa-chevron-right" style="color: #999; font-size: 14px;"></i>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <button class="chat-seller-btn" id="chatSellerBtn" onclick="openSellerRealtimeChat()" title="Chat">
                            <i class="fas fa-comments"></i>
                            <span>Chat</span>
                        </button>
                        <button class="add-to-cart-btn" id="addToCartBtn" onclick="handleAddToCart()">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="addToCartText">Masukkan Keranjang</span>
                        </button>
                        <button class="quick-buy-btn" id="quickBuyBtn" onclick="handleQuickBuy()">
                            <span>Beli Sekarang</span>
                        </button>
                    </div>



                </div>
            </div>

            <!-- Extended Product Info Card -->
            <div id="extendedProductInfo" class="extended-info" style="display: none;">
                <!-- Specifications (collapsible) -->
                <div class="collapsible-section" onclick="toggleSection('specsContent', 'specsIcon')">
                    <div class="section-header-row">
                        <div class="section-icon-bg">
                            <i class="fas fa-list-alt" style="color: #1976D2; font-size: 14px;"></i>
                        </div>
                        <h3>Spesifikasi Produk</h3>
                        <div style="flex: 1;"></div>
                        <i class="fas fa-chevron-down toggle-icon" id="specsIcon"></i>
                    </div>
                    <div class="collapsible-content" id="specsContent" onclick="event.stopPropagation()">
                        <div id="productSpecs"></div>
                    </div>
                </div>

                <!-- Description (collapsible) -->
                <div class="collapsible-section" onclick="toggleSection('descContent', 'descIcon')">
                    <div class="section-header-row">
                        <div class="section-icon-bg">
                            <i class="far fa-file-alt" style="color: #1976D2; font-size: 14px;"></i>
                        </div>
                        <h3>Deskripsi Produk</h3>
                        <div style="flex: 1;"></div>
                        <i class="fas fa-chevron-down toggle-icon" id="descIcon"></i>
                    </div>
                    <div class="collapsible-content" id="descContent" onclick="event.stopPropagation()">
                        <div class="description" id="productDescription"></div>
                    </div>
                </div>

                <!-- Stock Info (Hidden, integrated to specs) -->
                <div class="stock-info" id="stockInfo" style="display: none;">
                    <i class="fas fa-check-circle"></i>
                    <span id="stockText"></span>
                </div>

                <!-- Reviews Section -->
                <div class="collapsible-section" id="reviewsSection" style="cursor: default;">
                    <div class="section-header-row" style="margin-bottom: 6px;">
                        <div class="section-icon-bg">
                            <i class="far fa-star" style="color: #1976D2; font-size: 14px;"></i>
                        </div>
                        <h3>Review Produk</h3>
                        <div style="flex: 1;"></div>
                        <div style="display: flex; align-items: center; gap: 4px; background: #FFF8E1; padding: 6px 12px; border-radius: 20px;">
                            <i class="fas fa-star" style="color: #FFB300; font-size: 14px;"></i>
                            <span id="reviewAverageText" style="color: #EF6C00; font-weight: 700; font-size: 14px;">0.0</span>
                        </div>
                    </div>
                    <p style="color: #666; font-size: 13px; margin: 0 0 16px 42px;" id="reviewCountText">0 ulasan pengguna</p>
                    
                    <!-- Always visible content -->
                    <div id="reviewsContent" style="border-top: 1px solid rgba(25,118,210,0.05); padding-top: 16px;">
                        <div id="reviewsList">
                            <!-- Reviews will be loaded here -->
                        </div>
                        <div id="reviewsPaginationContainer" style="display: none; justify-content: center; align-items: center; gap: 16px; margin-top: 20px;"></div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div class="related-section" id="relatedProductsSection" style="display: none; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-top: 20px; padding: 24px 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h3 style="margin: 0; color: #0D47A1; font-size: 18px;">Produk Lainnya dari Toko Ini</h3>
                </div>
                <div style="position: relative;">
                    <button id="scrollLeftBtn" class="scroll-arrow-btn" onclick="scrollRelatedProducts(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="related-grid" id="relatedProductsGrid"></div>
                    <button id="scrollRightBtn" class="scroll-arrow-btn" onclick="scrollRelatedProducts(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>



    <!-- Snackbar -->
    <div class="snackbar" id="snackbar">
        <span id="snackbarText"></span>
    </div>

    <!-- Variant Selection Modal -->
    <div class="variant-modal" id="variantModal" onclick="closeVariantModalOnOverlay(event)">
        <div class="variant-modal-content">
            <div class="variant-modal-header">
                <div class="variant-modal-title">Pilih Varian Produk</div>
                <button class="variant-modal-close" onclick="closeVariantModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="variant-modal-body">
                <p class="variant-modal-subtitle" id="variantModalSubtitle">Pilih varian sebelum melanjutkan.</p>
                <div class="variant-options" id="variantOptions"></div>
            </div>
            <div class="variant-modal-footer">
                <button class="variant-btn cancel" onclick="closeVariantModal()">Batal</button>
                <button class="variant-btn confirm" id="variantConfirmBtn" onclick="confirmVariantSelection()">Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Quantity Selection Modal -->
    <div class="variant-modal" id="quantityModal" onclick="closeQuantityModalOnOverlay(event)">
        <div class="variant-modal-content">
            <div class="variant-modal-header">
                <div class="variant-modal-title">Jumlah Pesanan</div>
                <button class="variant-modal-close" onclick="closeQuantityModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="variant-modal-body">
                <p class="variant-modal-subtitle" id="quantityModalSubtitle">Tentukan jumlah yang ingin dipesan.</p>
                <div style="display: flex; align-items: center; justify-content: center; gap: 20px; padding: 20px 0;">
                    <button class="quantity-btn" id="modalDecreaseBtn" onclick="decreaseQuantity()" style="width: 44px; height: 44px; border-radius: 12px; border: none; background: #eef2f7; color: #1976D2; font-size: 18px; cursor: pointer;">
                        <i class="fas fa-minus"></i>
                    </button>
                    <div style="font-size: 28px; font-weight: 700; color: #0D47A1; width: 60px; text-align: center;" id="modalQuantityValue">1</div>
                    <button class="quantity-btn" id="modalIncreaseBtn" onclick="increaseQuantity()" style="width: 44px; height: 44px; border-radius: 12px; border: none; background: #1976D2; color: white; font-size: 18px; cursor: pointer;">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div style="text-align: center; color: #666; font-size: 14px;">
                    Tersedia: <span id="modalAvailableStock"></span> kg
                </div>
            </div>
            <div class="variant-modal-footer">
                <button class="variant-btn cancel" onclick="closeQuantityModal()">Batal</button>
                <button class="variant-btn confirm" id="quantityConfirmBtn" onclick="confirmQuantitySelection()">Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Success Added to Cart Modal -->
    <div class="success-modal" id="cartSuccessModal" onclick="closeCartSuccessModalOnOverlay(event)">
        <div class="success-modal-content">
            <div class="success-icon-container">
                <i class="fas fa-check"></i>
            </div>
            <h3 class="success-title">Produk Ditambahkan</h3>
            <p class="success-subtitle">Produk berhasil masuk ke keranjang belanja Anda.</p>
            <button class="success-btn-primary" onclick="window.location.href='/cart'">Lihat Keranjang</button>
            <button class="success-btn-secondary" onclick="closeCartSuccessModal()">Lanjut Belanja</button>
        </div>
    </div>

    <script>
        // Check web authentication state
        const isUserAuthenticated = {{ auth()->check() ? 'true' : 'false' }};

        // Global variables
        let currentProduct = null;
        let currentSellerChatUser = null;
        let currentQuantity = 1;
        let isFavorite = false;
        let isLoading = false;
        let currentImageIndex = 0;
        let pendingAction = null;
        let selectedVariantId = null;
        const productId = {{ $productId }};

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            initializeRealtimeChatOnDetail();
            loadProductDetail();
        });

        function initializeRealtimeChatOnDetail() {
            if (!window.IwakMartRealtimeChat) {
                console.warn('Realtime chat script belum tersedia.');
                return;
            }

            window.IwakMartRealtimeChat.initialize({
                panelTitle: 'Chat Penjual',
                emptyStateText: 'Mulai percakapan dengan penjual dari halaman produk.'
            });
        }

        function getSellerChatUserFromProduct(product, sellerData = null) {
            if (!product && !sellerData) {
                return null;
            }

            const productSeller = product?.seller || product?.penjual || null;
            const seller = sellerData || null;

            const sellerId =
                productSeller?.id ??
                productSeller?.user_id ??
                product?.penjual_id ??
                product?.seller_id ??
                product?.user_id ??
                seller?.id ??
                seller?.user_id ??
                seller?.seller_id;

            if (sellerId === undefined || sellerId === null || String(sellerId).trim() === '') {
                return null;
            }

            return {
                id: String(sellerId),
                name:
                    productSeller?.name ||
                    seller?.name ||
                    product?.seller_name ||
                    seller?.store_name ||
                    'Penjual',
                role: productSeller?.role || seller?.role || 'seller',
                avatar:
                    productSeller?.avatar ||
                    seller?.avatar ||
                    productSeller?.profile_photo_url ||
                    seller?.profile_photo_url ||
                    null
            };
        }

        async function openSellerRealtimeChat() {
            const token = typeof getAuthToken === 'function'
                ? getAuthToken()
                : (typeof getToken === 'function' ? getToken() : null);

            if (!token && !isUserAuthenticated) {
                if (typeof showLoginModal === 'function') {
                    showLoginModal();
                } else {
                    window.location.href = '/login';
                }
                return;
            }

            if (!window.IwakMartRealtimeChat) {
                showSnackbar('Fitur chat belum siap. Coba lagi sesaat.', 'error');
                return;
            }

            let sellerChatUser = currentSellerChatUser || getSellerChatUserFromProduct(currentProduct);

            if (!sellerChatUser && productId) {
                try {
                    const response = await fetch(`/api/products/${productId}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        const payload = data?.data || {};

                        if (payload.product) {
                            currentProduct = payload.product;
                        }

                        sellerChatUser = getSellerChatUserFromProduct(currentProduct, payload.seller || null);
                    }
                } catch (error) {
                    console.warn('Gagal memuat ulang data seller untuk chat:', error);
                }
            }

            if (!sellerChatUser) {
                showSnackbar('Informasi penjual tidak tersedia', 'error');
                return;
            }

            currentSellerChatUser = sellerChatUser;

            window.IwakMartRealtimeChat.openWithUser(sellerChatUser);
        }



        // Load product detail from API
        async function loadProductDetail() {
            try {
                showLoading(true);

                const response = await authenticatedFetch(`/api/products/${productId}`);

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();

                if (data.success) {
                    const payload = data.data || {};
                    currentProduct = payload.product || null;
                    currentSellerChatUser = getSellerChatUserFromProduct(currentProduct, payload.seller || null);

                    if (!currentProduct) {
                        throw new Error('Data produk tidak ditemukan');
                    }

                    const relatedProducts = Array.isArray(payload.related_products)
                        ? payload.related_products
                        : [];
                    displayProduct(currentProduct, relatedProducts);
                } else {
                    throw new Error(data.message || 'Failed to load product');
                }
            } catch (error) {
                console.error('Error loading product:', error);
                showSnackbar('Gagal memuat detail produk', 'error');
                // Redirect back to fishmarket if product not found
                setTimeout(() => {
                    window.location.href = '/fishmarket';
                }, 2000);
            } finally {
                showLoading(false);
            }
        }

        // Display product information
        function displayProduct(product, relatedProducts = []) {
            // Update page title
            document.title = `${product.nama} - IwakMart`;

            // Product category
            document.getElementById('productCategory').textContent = product.category?.nama || 'Kategori Ikan';

            // Product title
            document.getElementById('productTitle').textContent = product.nama;

            // Rating
            const ratingContainer = document.getElementById('productRating');
            const rating = parseFloat(product.rating_rata || 0);
            const reviewCount = product.jumlah_ulasan || 0;

            ratingContainer.style.display = 'flex';
            ratingContainer.style.alignItems = 'center';
            ratingContainer.innerHTML = `
                <i class="fas fa-star" style="color: #FFB300; font-size: 16px;"></i>
                <span style="color: #EF6C00; font-weight: 700; margin-left: 4px; font-size: 12px; font-family: 'Inter', sans-serif;">${rating.toFixed(1)}</span>
            `;

            // Price
            const priceRange = getVariantPriceRange(product);
            const priceLabelEl = document.getElementById('productPriceLabel');
            if (priceLabelEl) {
                priceLabelEl.textContent = priceRange ? 'Rentang harga per kg' : 'Harga per kg';
            }

            if (priceRange) {
                const minFormatted = `Rp ${formatPrice(priceRange.min)}`;
                const maxFormatted = `Rp ${formatPrice(priceRange.max)}`;
                document.getElementById('productPrice').textContent =
                    priceRange.min === priceRange.max ? minFormatted : `${minFormatted} - ${maxFormatted}`;
            } else {
                const price = parseFloat(product.harga || 0);
                document.getElementById('productPrice').textContent = `Rp ${formatPrice(price)}`;
            }

            // Seller
            document.getElementById('sellerName').textContent = product.seller?.name || 'Nama Penjual';
            window.currentSellerId = product.seller?.id || product.penjual_id;
            
            const sellerAvatarContainer = document.getElementById('sellerAvatarContainer');
            if (sellerAvatarContainer) {
                const avatar = product.seller?.avatar;
                if (avatar) {
                    const avatarUrl = getImageUrl(avatar);
                    sellerAvatarContainer.innerHTML = `<img src="${avatarUrl}" alt="Seller" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">`;
                    sellerAvatarContainer.style.background = 'transparent';
                } else {
                    sellerAvatarContainer.innerHTML = `<i class="fas fa-store"></i>`;
                    sellerAvatarContainer.style.background = '';
                }
            }

            // Get seller phone if available
            if (product.seller?.phone) {
                document.getElementById('sellerPhone').textContent = `📞 ${product.seller.phone}`;
            } else {
                document.getElementById('sellerPhone').textContent = '';
            }

            const chatSellerBtn = document.getElementById('chatSellerBtn');
            const sellerChatUser = getSellerChatUserFromProduct(product) || currentSellerChatUser;
            if (sellerChatUser) {
                currentSellerChatUser = sellerChatUser;
            }

            if (chatSellerBtn) {
                chatSellerBtn.disabled = !sellerChatUser;
                chatSellerBtn.title = sellerChatUser
                    ? 'Chat langsung dengan penjual'
                    : 'Informasi penjual tidak tersedia';
            }

            // Load seller store information
            const sellerStoreId =
                product.seller?.id ||
                product.penjual_id ||
                product.seller_id ||
                currentSellerChatUser?.id;



            // Description
            document.getElementById('productDescription').textContent = stripHtmlTags(product.deskripsi || 'Tidak ada deskripsi');

            // Specifications
            displaySpecs(product);

            // Stock info
            displayStockInfo(product);
            updateActionButtons(product.stok || 0);

            // Images
            displayImages(product.image_urls || []);

            // Update available stock display
            // (Moved to modal quantity controls)

            // Update quantity controls
            updateQuantityControls();

            // Display Reviews
            displayReviews(product);

            // Show product details
            displayRelatedProducts(relatedProducts);

            // Show product detail and extended info
            document.getElementById('productDetail').style.display = 'block';
            document.getElementById('extendedProductInfo').style.display = 'block';
        }

        // Generate star rating
        function generateStars(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= rating) {
                    stars += '<i class="fas fa-star star"></i>';
                } else if (i - 0.5 <= rating) {
                    stars += '<i class="fas fa-star-half-alt star"></i>';
                } else {
                    stars += '<i class="far fa-star star"></i>';
                }
            }
            return stars;
        }

        // Display specifications
        function displaySpecs(product) {
            const specsContainer = document.getElementById('productSpecs');
            const specs = [
                { label: 'Kategori', value: product.category?.nama || '-' },
                { label: 'Habitat Ikan', value: product.jenis_ikan || '-' },
                { label: 'Berat', value: `${product.berat || 0} kg` },
                { label: 'Stok', value: `${product.stok || 0} kg` }
            ];
            if (product.unggulan) {
                specs.push({ label: 'Status', value: 'Produk Unggulan', highlight: true });
            }

            specsContainer.innerHTML = specs.map(spec => `
                <div class="spec-row">
                    <span style="color: #666; font-size: 13px; font-weight: 500;">${spec.label}</span>
                    <span style="font-size: 13px; font-weight: ${spec.highlight ? '700' : '600'}; color: ${spec.highlight ? '#1976D2' : '#333'}; background: ${spec.highlight ? 'rgba(25,118,210,0.1)' : 'transparent'}; padding: ${spec.highlight ? '4px 8px' : '0'}; border-radius: ${spec.highlight ? '6px' : '0'};">${spec.value}</span>
                </div>
            `).join('');
        }

        // Display stock information
        function displayStockInfo(product) {
            const stockContainer = document.getElementById('stockInfo');
            const stock = product.stok || 0;

            if (stock > 0) {
                stockContainer.className = 'stock-info available';
                stockContainer.innerHTML = `
                    <i class="fas fa-check-circle"></i>
                    <span>Stok tersedia: ${stock} kg</span>
                `;
            } else {
                stockContainer.className = 'stock-info unavailable';
                stockContainer.innerHTML = `
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Stok habis</span>
                `;
            }
        }

                // Helper function to get image URL
        function getImageUrl(imagePath) {
            if (window.IwakMartImageUtils?.resolveImageUrl) {
                return window.IwakMartImageUtils.resolveImageUrl(imagePath, {
                    width: 800,
                    height: 800,
                    label: 'No Image'
                });
            }
            return imagePath || getNoImagePlaceholder(800, 800, 'No Image');
        }

        function normalizeProductImages(rawImages) {
            if (window.IwakMartImageUtils?.normalizeImages) {
                return window.IwakMartImageUtils.normalizeImages(rawImages);
            }
            return Array.isArray(rawImages) ? rawImages.filter(Boolean).map(String) : [];
        }

        // Display product images
        function displayImages(images) {
            const carousel = document.getElementById('imageCarousel');
            const indicators = document.getElementById('imageIndicators');

            if (!images || images.length === 0) {
                carousel.innerHTML = `
                    <img src="${getNoImagePlaceholder(400, 400, 'No Image')}"
                         alt="No Image" class="product-image active">
                `;
                indicators.innerHTML = '';
                return;
            }

            // Display images
            carousel.innerHTML = images.map((image, index) => `
                <img src="${getImageUrl(image)}"
                     alt="Product Image ${index + 1}"
                     class="product-image ${index === 0 ? 'active' : ''}"
                     loading="${index === 0 ? 'eager' : 'lazy'}"
                     onerror="this.src='${getNoImagePlaceholder(800, 800, 'No Image')}'">
            `).join('');

            // Display indicators if multiple images
            if (images.length > 1) {
                indicators.innerHTML = images.map((_, index) => `
                    <div class="indicator ${index === 0 ? 'active' : ''}"
                         onclick="showImage(${index})"></div>
                `).join('');

                // Add navigation arrows for desktop
                const navPrev = document.createElement('button');
                navPrev.className = 'image-nav prev';
                navPrev.innerHTML = '<i class="fas fa-chevron-left"></i>';
                navPrev.onclick = () => navigateImage('prev');

                const navNext = document.createElement('button');
                navNext.className = 'image-nav next';
                navNext.innerHTML = '<i class="fas fa-chevron-right"></i>';
                navNext.onclick = () => navigateImage('next');

                // Add touch indicator for mobile
                const touchIndicator = document.createElement('div');
                touchIndicator.className = 'touch-indicator';
                touchIndicator.textContent = 'Geser untuk melihat gambar lain';

                carousel.appendChild(navPrev);
                carousel.appendChild(navNext);
                carousel.appendChild(touchIndicator);

                // Setup swipe functionality for mobile
                setupImageSwipe();

                // Hide touch indicator after 3 seconds
                setTimeout(() => {
                    touchIndicator.style.opacity = '0';
                    touchIndicator.style.transition = 'opacity 0.5s ease';
                }, 3000);
            }
        }

        function getNoImagePlaceholder(width = 400, height = 400, label = 'No Image') {
            if (window.IwakMartImageUtils?.getNoImagePlaceholder) {
                return window.IwakMartImageUtils.getNoImagePlaceholder(width, height, label);
            }
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${height}"><rect width="100%" height="100%" fill="#BBDEFB"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#1976D2" font-family="Arial, sans-serif" font-size="20">${label}</text></svg>`;
            return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`;
        }

        // Show specific image
        function showImage(index) {
            const images = document.querySelectorAll('.product-image');
            const indicators = document.querySelectorAll('.indicator');

            // Hide all images
            images.forEach(img => img.classList.remove('active'));
            indicators.forEach(ind => ind.classList.remove('active'));

            // Show selected image
            if (images[index]) {
                images[index].classList.add('active');
                currentImageIndex = index;
            }

            if (indicators[index]) {
                indicators[index].classList.add('active');
            }
        }

        // Navigate between images
        function navigateImage(direction) {
            const images = document.querySelectorAll('.product-image');
            const totalImages = images.length;

            if (totalImages <= 1) return;

            let newIndex;
            if (direction === 'prev') {
                newIndex = currentImageIndex > 0 ? currentImageIndex - 1 : totalImages - 1;
            } else {
                newIndex = currentImageIndex < totalImages - 1 ? currentImageIndex + 1 : 0;
            }

            showImage(newIndex);
        }

        // Touch/swipe functionality for mobile
        function setupImageSwipe() {
            const carousel = document.getElementById('imageCarousel');
            if (!carousel) return;

            let startX = 0;
            let startY = 0;
            let endX = 0;
            let endY = 0;

            carousel.addEventListener('touchstart', function(e) {
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
            });

            carousel.addEventListener('touchend', function(e) {
                endX = e.changedTouches[0].clientX;
                endY = e.changedTouches[0].clientY;
                handleSwipe();
            });

            function handleSwipe() {
                const deltaX = endX - startX;
                const deltaY = endY - startY;
                const minSwipeDistance = 50;

                // Only handle horizontal swipes
                if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > minSwipeDistance) {
                    const images = document.querySelectorAll('.product-image');
                    const totalImages = images.length;

                    if (deltaX > 0) {
                        // Swipe right - previous image
                        const newIndex = currentImageIndex > 0 ? currentImageIndex - 1 : totalImages - 1;
                        showImage(newIndex);
                    } else {
                        // Swipe left - next image
                        const newIndex = currentImageIndex < totalImages - 1 ? currentImageIndex + 1 : 0;
                        showImage(newIndex);
                    }
                }
            }
        }

        // Quantity controls
        function decreaseQuantity() {
            if (currentQuantity > 1) {
                currentQuantity--;
                updateQuantityDisplay();
                updateQuantityControls();
            }
        }

        function increaseQuantity() {
            const maxStock = getMaxStockForSelection();
            if (currentQuantity < maxStock) {
                currentQuantity++;
                updateQuantityDisplay();
                updateQuantityControls();
            }
        }

        function getMaxStockForSelection() {
            if (!currentProduct) return 0;
            if (selectedVariantId) {
                const activeVariants = getActiveVariants(currentProduct);
                const chosenVariant = activeVariants.find(v => Number(v.id) === Number(selectedVariantId));
                if (chosenVariant) {
                    return Number(chosenVariant.stok || 0);
                }
            }
            return Number(currentProduct.stok || 0);
        }

        function updateQuantityDisplay() {
            const qtyElement = document.getElementById('modalQuantityValue');
            if (qtyElement) {
                qtyElement.textContent = currentQuantity;
            }
        }

        function updateQuantityControls() {
            const maxStock = getMaxStockForSelection();
            const decreaseBtn = document.getElementById('modalDecreaseBtn');
            const increaseBtn = document.getElementById('modalIncreaseBtn');
            const stockElement = document.getElementById('modalAvailableStock');
            
            if (stockElement) {
                stockElement.textContent = maxStock;
            }

            if (maxStock <= 0) {
                if (decreaseBtn) decreaseBtn.disabled = true;
                if (increaseBtn) increaseBtn.disabled = true;
                return;
            }

            if (decreaseBtn) decreaseBtn.disabled = currentQuantity <= 1;
            if (increaseBtn) increaseBtn.disabled = currentQuantity >= maxStock;
        }

        function displayRelatedProducts(products) {
            const section = document.getElementById('relatedProductsSection');
            const grid = document.getElementById('relatedProductsGrid');

            if (!section || !grid) return;

            if (!products || products.length === 0) {
                section.style.display = 'none';
                return;
            }

            section.style.display = 'block';

            grid.innerHTML = products.map(product => {
                // More robust image extraction matching homepage logic
                let extractedImage = '';
                if (product.main_image_url) {
                    extractedImage = product.main_image_url;
                } else if (Array.isArray(product.gambar) && product.gambar.length > 0) {
                    extractedImage = product.gambar[0];
                } else if (typeof product.gambar === 'string') {
                    try {
                        const parsed = JSON.parse(product.gambar);
                        if (Array.isArray(parsed) && parsed.length > 0) {
                            extractedImage = parsed[0];
                        } else {
                            extractedImage = product.gambar;
                        }
                    } catch (e) {
                        extractedImage = product.gambar;
                    }
                } else if (product.gambars && product.gambars.length > 0) {
                    extractedImage = product.gambars[0].gambar;
                }

                const imageUrl = extractedImage ? getImageUrl(extractedImage) : '/images/no-image.png';
                
                const fishType = product.jenis_ikan || product.kategori?.nama || product.kategori_nama || '-';

                const price = typeof product.harga_min === 'number' 
                    ? 'Rp ' + product.harga_min.toLocaleString('id-ID') 
                    : 'Rp ' + (product.harga || 0).toLocaleString('id-ID');
                
                const rating = parseFloat(product.rating_rata || product.rating || 0).toFixed(1);
                
                let starsHtml = '<div style="display: flex; gap: 2px; margin-bottom: 8px;">';
                for (let i = 1; i <= 5; i++) {
                    if (rating >= i) {
                        starsHtml += '<i class="fas fa-star" style="color: #FFB300; font-size: 12px;"></i>';
                    } else if (rating >= i - 0.5) {
                        starsHtml += '<i class="fas fa-star-half-alt" style="color: #FFB300; font-size: 12px;"></i>';
                    } else {
                        starsHtml += '<i class="far fa-star" style="color: #FFB300; font-size: 12px;"></i>';
                    }
                }
                starsHtml += '</div>';
                
                return `
                    <a href="/product/${product.id}" class="related-card">
                        <div class="related-image-container">
                            <img src="${imageUrl}" alt="${product.nama}" class="related-image" onerror="this.src='/images/no-image.png'">
                            <div class="fish-type-badge">${fishType}</div>
                        </div>
                        <div class="related-body">
                            <div class="related-name">${product.nama}</div>
                            ${starsHtml}
                            <div class="related-price-container">
                                <span class="related-price">${price}</span>
                            </div>
                        </div>
                    </a>
                `;
            }).join('');
            
            updateScrollButtons();
            
            // Add scroll listener to update button visibility
            grid.addEventListener('scroll', updateScrollButtons);
            // Also update on window resize
            window.addEventListener('resize', updateScrollButtons);
        }

        function scrollRelatedProducts(direction) {
            const grid = document.getElementById('relatedProductsGrid');
            if (grid) {
                const scrollAmount = direction * 340; // Approx width of 2 cards + gap
                grid.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }

        function updateScrollButtons() {
            const grid = document.getElementById('relatedProductsGrid');
            const leftBtn = document.getElementById('scrollLeftBtn');
            const rightBtn = document.getElementById('scrollRightBtn');
            
            if (!grid || !leftBtn || !rightBtn) return;
            
            // Allow 5px threshold for rounding errors
            const isAtStart = grid.scrollLeft <= 5;
            const isAtEnd = grid.scrollLeft + grid.clientWidth >= grid.scrollWidth - 5;
            
            // Hide buttons if total content is smaller than container
            if (grid.scrollWidth <= grid.clientWidth) {
                leftBtn.style.display = 'none';
                rightBtn.style.display = 'none';
                return;
            }
            
            // Ensure buttons are in flex mode when displayed
            leftBtn.style.display = isAtStart ? 'none' : 'flex';
            rightBtn.style.display = isAtEnd ? 'none' : 'flex';
        }

        // Quantity Modal
        function openQuantityModal(action, presetVariantId = null) {
            if (!currentProduct) return;
            pendingAction = action;
            if (presetVariantId) {
                selectedVariantId = presetVariantId;
            }
            
            const maxStock = getMaxStockForSelection();
            if (maxStock <= 0) {
                showSnackbar('Produk sedang habis', 'error');
                return;
            }

            currentQuantity = 1;
            updateQuantityDisplay();
            updateQuantityControls();

            document.getElementById('quantityModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeQuantityModal() {
            document.getElementById('quantityModal').classList.remove('show');
            document.body.style.overflow = '';
            pendingAction = null;
        }

        function closeQuantityModalOnOverlay(event) {
            if (event.target.id === 'quantityModal') {
                closeQuantityModal();
            }
        }

        function confirmQuantitySelection() {
            // Save values BEFORE closing modal (close resets them to null)
            const action = pendingAction;
            const variantId = selectedVariantId;

            closeQuantityModal();
            
            // Wait for modal transition, use saved values
            setTimeout(() => {
                if (action === 'cart') {
                    handleAddToCart(variantId, true, true);
                } else if (action === 'buy') {
                    handleQuickBuy(variantId, true, true);
                }
            }, 300);
        }

        function updateActionButtons(stock) {
            const addToCartBtn = document.getElementById('addToCartBtn');
            const addToCartText = document.getElementById('addToCartText');
            const quickBuyBtn = document.getElementById('quickBuyBtn');

            const isOutOfStock = (stock || 0) <= 0;
            addToCartBtn.disabled = isOutOfStock;
            quickBuyBtn.disabled = isOutOfStock;
            addToCartText.textContent = isOutOfStock ? 'Stok Habis' : 'Masukkan Keranjang';
        }



        function formatDate(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            if (isNaN(date.getTime())) return dateStr;
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        }

        let productReviews = [];
        let reviewsCurrentPage = 1;
        const REVIEWS_PER_PAGE = 5;

        function displayReviews(product) {
            const section = document.getElementById('reviewsSection');
            const list = document.getElementById('reviewsList');
            const countText = document.getElementById('reviewCountText');
            const avgText = document.getElementById('reviewAverageText');

            if (!section || !list) return;

            productReviews = product.reviews || [];
            reviewsCurrentPage = 1;

            const count = product.review_count || product.total_reviews || product.jumlah_ulasan || productReviews.length || 0;
            const rating = parseFloat(product.rating_rata || product.rating || 0).toFixed(1);

            countText.textContent = `${count} ulasan pengguna`;
            avgText.textContent = rating;

            renderReviewsPage();
        }

        function renderReviewsPage() {
            const list = document.getElementById('reviewsList');
            const paginationContainer = document.getElementById('reviewsPaginationContainer');

            if (!list) return;

            if (productReviews.length === 0) {
                list.innerHTML = `
                    <div style="text-align: center; padding: 20px 0;">
                        <i class="far fa-comment-alt" style="font-size: 32px; color: #cfd8dc; margin-bottom: 12px;"></i>
                        <div style="color: #607d8b; font-size: 13px;">Belum ada review untuk produk ini.</div>
                    </div>
                `;
                if (paginationContainer) paginationContainer.style.display = 'none';
                return;
            }

            const startIndex = (reviewsCurrentPage - 1) * REVIEWS_PER_PAGE;
            const endIndex = startIndex + REVIEWS_PER_PAGE;
            const paginatedReviews = productReviews.slice(startIndex, endIndex);

            const reviewsHtml = paginatedReviews.map(review => {
                const user = review.user || review.pengguna || {};
                const name = user.name || user.nama || review.nama_pengguna || 'Pengguna';
                const avatar = user.profile_photo_url || user.avatar || review.avatar || '';
                const initial = name.charAt(0).toUpperCase();
                const avatarUrl = avatar ? getImageUrl(avatar) : '';
                const avatarHtml = avatarUrl 
                    ? `<img src="${avatarUrl}" alt="${name}" onerror="this.outerHTML='${initial}'">`
                    : initial;
                const stars = Array(5).fill(0).map((_, i) => 
                    `<i class="fas fa-star" style="color: ${i < (review.rating || 5) ? '#FFD700' : '#e0e0e0'}"></i>`
                ).join('');

                const comment = review.comment || review.komentar || review.ulasan || review.review || '';
                
                let replyHtml = '';
                const reviewReply = review.review_reply || review.reply || review.balasan;
                if (reviewReply) {
                    const replyText = typeof reviewReply === 'object' ? (reviewReply.comment || reviewReply.komentar || reviewReply.reply || '') : reviewReply;
                    if (replyText) {
                        replyHtml = `
                            <div style="margin-top: 12px; padding: 12px; background: #E8F5E9; border-radius: 10px; border: 1px solid #C8E6C9;">
                                <span style="font-weight: bold; color: #2E7D32; font-size: 13px;">Balasan Penjual: </span>
                                <span style="color: #1B5E20; font-size: 13px; line-height: 1.4;">${replyText}</span>
                            </div>
                        `;
                    }
                }

                return `
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">${avatarHtml}</div>
                                <div>
                                    <div class="reviewer-name">${name}</div>
                                    <div class="review-date">${formatDate(review.created_at)}</div>
                                </div>
                            </div>
                            <div class="review-stars">${stars}</div>
                        </div>
                        <div class="review-content">${comment}</div>
                        ${replyHtml}
                    </div>
                `;
            }).join('');

            list.innerHTML = reviewsHtml;

            if (paginationContainer) {
                if (productReviews.length > REVIEWS_PER_PAGE) {
                    const totalPages = Math.ceil(productReviews.length / REVIEWS_PER_PAGE);
                    paginationContainer.innerHTML = `
                        <button onclick="changeReviewPage(-1)" ${reviewsCurrentPage === 1 ? 'disabled' : ''} style="padding: 6px 12px; border-radius: 8px; border: 1px solid #ddd; background: ${reviewsCurrentPage === 1 ? '#f5f5f5' : 'white'}; cursor: ${reviewsCurrentPage === 1 ? 'not-allowed' : 'pointer'}; color: ${reviewsCurrentPage === 1 ? '#aaa' : '#1976D2'}"><i class="fas fa-chevron-left"></i></button>
                        <span style="font-size: 13px; font-weight: 600; color: #666;">Halaman ${reviewsCurrentPage} dari ${totalPages}</span>
                        <button onclick="changeReviewPage(1)" ${reviewsCurrentPage === totalPages ? 'disabled' : ''} style="padding: 6px 12px; border-radius: 8px; border: 1px solid #ddd; background: ${reviewsCurrentPage === totalPages ? '#f5f5f5' : 'white'}; cursor: ${reviewsCurrentPage === totalPages ? 'not-allowed' : 'pointer'}; color: ${reviewsCurrentPage === totalPages ? '#aaa' : '#1976D2'}"><i class="fas fa-chevron-right"></i></button>
                    `;
                    paginationContainer.style.display = 'flex';
                } else {
                    paginationContainer.style.display = 'none';
                }
            }
        }

        function changeReviewPage(delta) {
            const totalPages = Math.ceil(productReviews.length / REVIEWS_PER_PAGE);
            reviewsCurrentPage += delta;
            if (reviewsCurrentPage < 1) reviewsCurrentPage = 1;
            if (reviewsCurrentPage > totalPages) reviewsCurrentPage = totalPages;
            renderReviewsPage();
            // Scroll to reviews section smoothly
            document.getElementById('reviewsSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Add to cart
        async function handleAddToCart(variantId = null, bypassVariantPrompt = false, quantityConfirmed = false) {
            // Check authentication first
            const token = getAuthToken ? getAuthToken() : null;
            if (!token && !isUserAuthenticated) {
                showLoginModal();
                return;
            }

            if (isLoading || !currentProduct) return;

            const activeVariants = getActiveVariants(currentProduct);
            if (!bypassVariantPrompt && activeVariants.length > 0 && !variantId) {
                openVariantModal('cart');
                return;
            }
            
            if (!quantityConfirmed) {
                openQuantityModal('cart', variantId);
                return;
            }

            const stock = currentProduct.stok || 0;
            if (stock <= 0) {
                showSnackbar('Produk sedang tidak tersedia', 'error');
                return;
            }

            const chosenVariant = variantId
                ? activeVariants.find(v => Number(v.id) === Number(variantId))
                : null;

            if (variantId && !chosenVariant) {
                showSnackbar('Varian tidak valid', 'error');
                return;
            }

            if (chosenVariant && Number(chosenVariant.stok || 0) < currentQuantity) {
                showSnackbar(`Stok varian ${chosenVariant.nama} tidak mencukupi`, 'error');
                return;
            }

            try {
                setLoading(true);

                const response = await authenticatedFetch('/api/cart', {
                    method: 'POST',
                    body: JSON.stringify({
                        produk_id: currentProduct.id,
                        product_variant_id: chosenVariant ? chosenVariant.id : null,
                        jumlah: currentQuantity
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Update cart badge if function exists (for fishmarket page)
                    if (typeof refreshCartCount === 'function') {
                        refreshCartCount();
                    }

                    // Show success modal like Flutter
                    openCartSuccessModal();
                } else {
                    throw new Error(data.message || 'Gagal menambahkan ke keranjang');
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
                showSnackbar(error.message || 'Terjadi kesalahan saat menambahkan ke keranjang', 'error');
            } finally {
                setLoading(false);
            }
        }

        // Quick buy
        async function handleQuickBuy(variantId = null, bypassVariantPrompt = false, quantityConfirmed = false) {
            // Check authentication first
            const token = getAuthToken ? getAuthToken() : null;
            if (!token && !isUserAuthenticated) {
                showLoginModal();
                return;
            }

            if (isLoading || !currentProduct) return;

            const activeVariants = getActiveVariants(currentProduct);
            if (!bypassVariantPrompt && activeVariants.length > 0 && !variantId) {
                openVariantModal('buy');
                return;
            }

            if (!quantityConfirmed) {
                openQuantityModal('buy', variantId);
                return;
            }

            const stock = currentProduct?.stok || 0;
            if (stock <= 0) {
                showSnackbar('Produk sedang tidak tersedia', 'error');
                return;
            }

            const chosenVariant = variantId
                ? activeVariants.find(v => Number(v.id) === Number(variantId))
                : null;

            if (variantId && !chosenVariant) {
                showSnackbar('Varian tidak valid', 'error');
                return;
            }

            if (chosenVariant && Number(chosenVariant.stok || 0) < currentQuantity) {
                showSnackbar(`Stok varian ${chosenVariant.nama} tidak mencukupi`, 'error');
                return;
            }

            try {
                setLoading(true);

                // Add to cart first
                const response = await authenticatedFetch('/api/cart', {
                    method: 'POST',
                    body: JSON.stringify({
                        produk_id: currentProduct.id,
                        product_variant_id: chosenVariant ? chosenVariant.id : null,
                        jumlah: currentQuantity
                    })
                });

                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal memproses beli sekarang');
                }

                // Fetch cart to get the item with full product data
                const cartRes = await authenticatedFetch('/api/cart');
                const cartData = await cartRes.json();
                const cartItems = cartData.data?.items || [];

                // Find the item we just added (last matching product)
                const addedItem = cartItems.filter(ci => 
                    ci.product && ci.product.id === currentProduct.id
                ).pop();

                if (addedItem) {
                    sessionStorage.setItem('checkout_items', JSON.stringify([addedItem]));
                    sessionStorage.setItem('checkout_count', '1');
                } else if (cartItems.length > 0) {
                    // Fallback: use last cart item
                    sessionStorage.setItem('checkout_items', JSON.stringify([cartItems[cartItems.length - 1]]));
                    sessionStorage.setItem('checkout_count', '1');
                }

                window.location.href = '/checkout';
            } catch (error) {
                console.error('Error quick buy:', error);
                showSnackbar(error.message || 'Terjadi kesalahan saat memproses beli', 'error');
            } finally {
                setLoading(false);
            }
        }

        function getActiveVariants(product) {
            if (!product || !Array.isArray(product.variants)) {
                return [];
            }

            const order = { kecil: 1, sedang: 2, besar: 3 };

            return product.variants
                .filter(variant => !!variant && variant.aktif !== false)
                .sort((a, b) => {
                    const left = order[(a.nama || '').toString().toLowerCase()] || 999;
                    const right = order[(b.nama || '').toString().toLowerCase()] || 999;
                    return left - right;
                });
        }

        function getVariantPriceRange(product) {
            const activeVariants = getActiveVariants(product);
            if (activeVariants.length === 0) {
                return null;
            }

            const prices = activeVariants
                .map((variant) => Number(variant.harga || 0))
                .filter((price) => Number.isFinite(price) && price >= 0);

            if (prices.length === 0) {
                return null;
            }

            return {
                min: Math.min(...prices),
                max: Math.max(...prices),
            };
        }

        function openVariantModal(action) {
            const variants = getActiveVariants(currentProduct);
            if (variants.length === 0) {
                return;
            }

            pendingAction = action;
            selectedVariantId = null;

            const subtitle = action === 'buy'
                ? 'Pilih varian untuk lanjut beli sekarang.'
                : 'Pilih varian untuk dimasukkan ke keranjang.';

            document.getElementById('variantModalSubtitle').textContent = subtitle;

            const optionsContainer = document.getElementById('variantOptions');
            optionsContainer.innerHTML = variants.map((variant) => {
                const stock = Number(variant.stok || 0);
                const isDisabled = stock <= 0;
                return `
                    <div class="variant-option ${isDisabled ? 'disabled' : ''}"
                         data-variant-id="${variant.id}"
                         onclick="selectVariantOption(${variant.id}, ${isDisabled ? 'true' : 'false'})">
                        <div>
                            <div class="variant-name">${variant.nama || '-'}</div>
                            <div class="variant-meta">Stok: ${stock}</div>
                        </div>
                        <div class="variant-price">Rp ${formatPrice(parseFloat(variant.harga || 0))}</div>
                    </div>
                `;
            }).join('');

            const confirmBtn = document.getElementById('variantConfirmBtn');
            confirmBtn.textContent = action === 'buy' ? 'Beli Sekarang' : 'Masukkan Keranjang';

            document.getElementById('variantModal').classList.add('show');
        }

        function selectVariantOption(variantId, isDisabled) {
            if (isDisabled) {
                return;
            }

            selectedVariantId = Number(variantId);
            document.querySelectorAll('.variant-option').forEach(option => {
                option.classList.remove('selected');
            });

            const activeOption = document.querySelector(`.variant-option[data-variant-id="${variantId}"]`);
            if (activeOption) {
                activeOption.classList.add('selected');
            }
        }

        function confirmVariantSelection() {
            if (!selectedVariantId) {
                showSnackbar('Pilih varian terlebih dahulu', 'error');
                return;
            }

            const action = pendingAction;
            const chosenVariantId = selectedVariantId;
            closeVariantModal();

            // Wait for modal transition
            setTimeout(() => {
                openQuantityModal(action, chosenVariantId);
            }, 300);
        }

        function closeVariantModalOnOverlay(event) {
            if (event.target && event.target.id === 'variantModal') {
                closeVariantModal();
            }
        }

        function closeVariantModal() {
            document.getElementById('variantModal').classList.remove('show');
            document.body.style.overflow = '';
            selectedVariantId = null;
            pendingAction = null;
        }

        function openCartSuccessModal() {
            document.getElementById('cartSuccessModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeCartSuccessModal() {
            document.getElementById('cartSuccessModal').classList.remove('show');
            document.body.style.overflow = '';
        }

        function closeCartSuccessModalOnOverlay(event) {
            if (event.target.id === 'cartSuccessModal') {
                closeCartSuccessModal();
            }
        }

        function showLoginModal() {
            // Show login required modal
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(15, 23, 42, 0.6);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
                font-family: 'Inter', sans-serif;
                padding: 20px;
                box-sizing: border-box;
            `;
            modal.innerHTML = `
                <style>
                    @keyframes modalPopIn {
                        0% { opacity: 0; transform: scale(0.9) translateY(20px); }
                        100% { opacity: 1; transform: scale(1) translateY(0); }
                    }
                    .iwak-login-btn {
                        background: linear-gradient(135deg, #1565C0, #0D47A1) !important;
                        color: white !important;
                        border: none !important;
                        padding: 14px !important;
                        border-radius: 12px !important;
                        cursor: pointer !important;
                        font-weight: 700 !important;
                        font-size: 15px !important;
                        transition: all 0.2s ease !important;
                        width: 100% !important;
                        box-shadow: 0 4px 12px rgba(21, 101, 192, 0.2) !important;
                    }
                    .iwak-login-btn:hover {
                        transform: translateY(-2px) !important;
                        box-shadow: 0 6px 16px rgba(21, 101, 192, 0.3) !important;
                    }
                    .iwak-cancel-btn {
                        background: #f1f5f9 !important;
                        color: #475569 !important;
                        border: none !important;
                        padding: 14px !important;
                        border-radius: 12px !important;
                        cursor: pointer !important;
                        font-weight: 600 !important;
                        font-size: 15px !important;
                        transition: all 0.2s ease !important;
                        width: 100% !important;
                    }
                    .iwak-cancel-btn:hover {
                        background: #e2e8f0 !important;
                        color: #1e293b !important;
                    }
                </style>
                <div style="
                    background: white;
                    padding: 32px 24px;
                    border-radius: 20px;
                    text-align: center;
                    box-shadow: 0 24px 48px rgba(0, 0, 0, 0.2);
                    max-width: 340px;
                    width: 100%;
                    animation: modalPopIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
                    position: relative;
                    overflow: hidden;
                ">
                    <div style="
                        position: absolute;
                        top: 0; left: 0; right: 0;
                        height: 6px;
                        background: linear-gradient(135deg, #1565C0, #0D47A1);
                    "></div>
                    <div style="
                        width: 72px;
                        height: 72px;
                        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
                        border-radius: 50%;
                        margin: 0 auto 20px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: #1565C0;
                        font-size: 28px;
                        box-shadow: 0 8px 16px rgba(21, 101, 192, 0.15);
                        border: 4px solid white;
                    ">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 style="margin: 0 0 10px; color: #1e293b; font-size: 20px; font-weight: 800; letter-spacing: -0.5px;">Login Diperlukan</h3>
                    <p style="color: #64748b; margin: 0 0 28px; font-size: 14px; line-height: 1.5;">Silakan masuk ke akun Anda terlebih dahulu untuk menambahkan produk ini ke keranjang.</p>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <button onclick="window.location.href='/login'" class="iwak-login-btn">Masuk Sekarang</button>
                        <button onclick="this.closest('[style*=\\'position: fixed\\']').remove()" class="iwak-cancel-btn">Nanti Saja</button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);

            // Auto remove modal after 10 seconds
            setTimeout(() => {
                if (modal.parentElement) {
                    modal.remove();
                }
            }, 10000);
        }

        // Toggle favorite (placeholder)
        function toggleFavorite() {
            isFavorite = !isFavorite;
            const icon = document.getElementById('favoriteIcon');
            icon.className = isFavorite ? 'fas fa-heart' : 'far fa-heart';
            showSnackbar(isFavorite ? 'Ditambahkan ke favorit' : 'Dihapus dari favorit', 'success');
        }

        // Share product (placeholder)
        function shareProduct() {
            if (navigator.share && currentProduct) {
                navigator.share({
                    title: currentProduct.nama,
                    text: `Lihat ${currentProduct.nama} di IwakMart`,
                    url: window.location.href
                });
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(() => {
                    showSnackbar('Link berhasil disalin', 'success');
                });
            }
        }

        // Navigation
        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = '/fishmarket';
            }
        }

        // Utility functions
        function toggleSection(contentId, iconId) {
            const content = document.getElementById(contentId);
            const icon = document.getElementById(iconId);
            if (!content || !icon) return;
            
            if (content.style.display === 'block') {
                content.style.display = 'none';
                icon.style.transform = 'rotate(0deg)';
            } else {
                content.style.display = 'block';
                icon.style.transform = 'rotate(180deg)';
            }
        }

        function formatPrice(price) {
            return new Intl.NumberFormat('id-ID').format(price);
        }

        function stripHtmlTags(html) {
            const temp = document.createElement('div');
            temp.innerHTML = html;
            return temp.textContent || temp.innerText || '';
        }

        function showLoading(show) {
            const loadingState = document.getElementById('loadingState');
            const productDetail = document.getElementById('productDetail');

            const extendedProductInfo = document.getElementById('extendedProductInfo');

            if (show) {
                loadingState.style.display = 'flex';
                productDetail.style.display = 'none';
                if (extendedProductInfo) extendedProductInfo.style.display = 'none';
            } else {
                loadingState.style.display = 'none';
            }
        }

        function setLoading(loading) {
            isLoading = loading;
            const addToCartBtn = document.getElementById('addToCartBtn');

            if (loading) {
                addToCartBtn.disabled = true;
                addToCartBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Loading...</span>';
            } else {
                addToCartBtn.disabled = false;
                addToCartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> <span id="addToCartText">Masukkan Keranjang</span>';
            }
        }

        function showSnackbar(message, type = 'success') {
            const snackbar = document.getElementById('snackbar');
            const snackbarText = document.getElementById('snackbarText');

            snackbarText.textContent = message;
            snackbar.className = `snackbar ${type}`;
            snackbar.classList.add('show');

            setTimeout(() => {
                snackbar.classList.remove('show');
            }, 3000);
        }
    </script>
</body>
</html>
