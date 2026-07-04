<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IwakMart - Fish Market</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="/js/auth.js"></script>
    <script src="/js/image-utils.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.4/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.4/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.4/firebase-firestore-compat.js"></script>
    <script src="/js/realtime-chat.js"></script>
    <!-- Swiper CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F0F8FF; /* Alice Blue background */
            min-height: 100vh;
            line-height: 1.6;
        }

        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Shopee-like Header Styling */
        .header-wrapper {
            background: linear-gradient(to bottom, #1565C0, #0D47A1);
            color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .top-nav {
            display: flex;
            justify-content: space-between;
            padding: 8px 5%;
            font-size: 13px;
        }
        .top-nav a {
            color: white;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .nav-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            font-weight: 500;
        }
        .nav-pill:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }
        .nav-pill i {
            font-size: 14px;
        }
        .nav-btn {
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .nav-btn-outline {
            border: 1px solid rgba(255, 255, 255, 0.6);
            color: white;
            background: transparent;
        }
        .nav-btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-1px);
        }
        .nav-btn-solid {
            background: white;
            color: #1565C0 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .nav-btn-solid:hover {
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .main-header {
            display: flex;
            align-items: center;
            padding: 15px 5% 20px;
            gap: 40px;
        }
        .search-wrapper {
            display: flex;
            background: white;
            border-radius: 8px;
            padding: 4px;
            height: 46px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: box-shadow 0.2s ease;
        }
        .search-wrapper:focus-within {
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .search-wrapper input {
            flex: 1;
            border: none;
            outline: none;
            padding: 0 16px;
            font-size: 15px;
            color: #333;
            background: transparent;
        }
        .search-wrapper input::placeholder {
            color: #94a3b8;
        }
        .search-wrapper button.search-btn {
            background: linear-gradient(135deg, #1565C0, #0D47A1);
            border: none;
            color: white;
            width: 70px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .search-wrapper button.search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(13, 71, 161, 0.3);
        }
        .cart-icon-wrapper {
            display: inline-flex;
            align-items: center;
            transition: all 0.2s ease;
            color: white;
            text-decoration: none;
            font-size: 24px;
            position: relative;
        }
        .cart-icon-wrapper:hover {
            color: #E3F2FD;
            transform: scale(1.1);
        }
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -12px;
            background: #ef4444;
            color: white;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 12px;
            border: 2px solid #0D47A1;
            font-weight: 800;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            min-width: 14px;
            text-align: center;
        }
        .cart-badge.hidden {
            display: none;
        }
        /* End Shopee-like Header */

        .chat-fab {
            position: fixed;
            right: 22px;
            bottom: 94px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, #1E8E3E, #2E7D32);
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 26px rgba(46, 125, 50, 0.28);
            z-index: 1050;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .chat-fab:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 16px 30px rgba(46, 125, 50, 0.34);
        }

        .chat-fab-badge {
            position: absolute;
            top: -4px;
            right: -2px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: #FF5722;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            line-height: 1;
        }

        .chat-fab-badge.hidden {
            display: none;
        }

        .filter-fab {
            position: fixed;
            right: 22px;
            bottom: 26px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, #1565C0, #0D47A1);
            color: #fff;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 26px rgba(13, 71, 161, 0.28);
            z-index: 1050;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .filter-fab:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 16px 30px rgba(13, 71, 161, 0.34);
        }

        .filter-popup-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.42);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1100;
            padding: 20px;
        }

        .filter-popup-overlay.show {
            display: flex;
        }

        /* Appointment Modal */
        .appointment-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
            padding: 20px;
        }

        .appointment-modal-overlay.show {
            display: flex;
        }

        .appointment-modal {
            background: #F0F8FF;
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            animation: modalFadeIn 0.3s ease;
        }

        .appointment-modal-header {
            background: linear-gradient(135deg, #1565C0 0%, #002171 100%);
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .appointment-modal-title {
            color: white;
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .appointment-modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .appointment-modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        .appointment-modal-body {
            padding: 24px;
        }

        .appointment-banner {
            background: linear-gradient(135deg, #1976D2 0%, #0D47A1 100%);
            padding: 20px;
            border-radius: 16px;
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(13, 71, 161, 0.15);
        }

        .appointment-banner-title {
            color: white;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .appointment-banner-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            line-height: 1.4;
        }

        .appointment-banner-icon {
            background: rgba(255, 255, 255, 0.2);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            flex-shrink: 0;
        }

        .appointment-role-card {
            background: white;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
            margin-bottom: 14px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.04);
            border-right: 1px solid rgba(0,0,0,0.04);
            border-top: 1px solid rgba(0,0,0,0.04);
            border-bottom: 1px solid rgba(0,0,0,0.04);
            transition: all 0.2s;
        }

        .appointment-role-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .appointment-role-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .appointment-role-content {
            flex: 1;
        }

        .appointment-role-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .appointment-role-desc {
            font-size: 12px;
            color: #666;
            line-height: 1.4;
        }

        .appointment-role-arrow {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .filter-popup {
            width: min(680px, 96vw);
            max-height: 88vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 18px;
            border: 1px solid #e3e8ee;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
            animation: popupFadeIn 0.2s ease;
        }

        .filter-popup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px;
            border-bottom: 1px solid #eef2f6;
        }

        .filter-popup-title {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #0D47A1;
        }

        .filter-popup-close {
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #eef2f7;
            color: #5f6b7a;
            cursor: pointer;
            font-size: 13px;
        }

        .filter-popup-body {
            padding: 16px 18px 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .filter-popup-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }

        @keyframes popupFadeIn {
            from {
                transform: translateY(10px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .price-filter-panel {
            margin-top: 4px;
            padding-top: 14px;
            border-top: 1px solid #e9ecef;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .quick-price-filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .quick-price-btn {
            border: 1px solid #cfd8dc;
            background: #f8fafc;
            color: #455a64;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .quick-price-btn:hover {
            background: #e3f2fd;
            border-color: #64b5f6;
            color: #0d47a1;
        }

        .quick-price-btn.active {
            background: linear-gradient(135deg, #1565C0, #0D47A1);
            color: white;
            border-color: #0D47A1;
            box-shadow: 0 6px 14px rgba(13, 71, 161, 0.2);
        }

        .price-filter-controls {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .price-filter-controls .price-input {
            max-width: 160px;
            padding: 8px 10px;
            font-size: 13px;
        }

        .price-filter-divider {
            color: #607d8b;
            font-weight: 600;
        }

        .price-filter-actions {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }

        .price-filter-btn {
            border: none;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .price-filter-btn:hover {
            transform: translateY(-1px);
        }

        .price-filter-btn.apply {
            background: #1565C0;
            color: white;
            box-shadow: 0 6px 12px rgba(21, 101, 192, 0.2);
        }

        .price-filter-btn.reset {
            background: #eceff1;
            color: #455a64;
        }

        .app-bar-filters {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 16px 20px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 16px;
            z-index: 1;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-group label {
            font-size: 11px;
            font-weight: 600;
            color: #1976D2;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-select, .price-input {
            padding: 6px 10px;
            border: 1px solid rgba(25, 118, 210, 0.3);
            border-radius: 8px;
            background: white;
            font-size: 12px;
            color: #495057;
            transition: border-color 0.2s ease;
        }

        .filter-select:focus, .price-input:focus {
            outline: none;
            border-color: #1976D2;
            box-shadow: 0 0 0 2px rgba(25, 118, 210, 0.1);
        }

        .price-range {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .price-input {
            flex: 1;
        }

        .price-range span {
            color: #6C757D;
            font-weight: 500;
            font-size: 12px;
        }

        .search-results-info {
            margin: 16px 20px;
            padding: 12px 16px;
            background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
            border-radius: 8px;
            color: #1976D2;
            font-size: 14px;
            font-weight: 500;
            display: none;
        }

        .search-results-info.show {
            display: block;
        }

        /* Image Carousel */
        .image-slider {
            height: 220px; /* Optimal height for mobile screens */
            margin: 24px 20px; /* Added 20px left and right margin */
            position: relative;
            overflow: hidden;
            border-radius: 20px; /* Ensure rounded corners */
        }

        @media (min-width: 768px) {
            .image-slider {
                height: 360px; /* Taller on larger screens */
                margin: 24px 5%; /* wider margin on desktop */
            }
        }

        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            width: 100%;
            height: 100%;
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            background: linear-gradient(135deg, #1976D2, #1565C0);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .swiper-pagination-bullet {
            background: rgba(255, 255, 255, 0.5);
            opacity: 1;
        }

        .swiper-pagination-bullet-active {
            background: #ffffff;
            width: 20px;
            border-radius: 8px;
        }

        .slider-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            z-index: 2;
        }

        .slider-content {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            color: white;
            z-index: 3;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .slider-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.7);
        }

        .slider-subtitle {
            font-size: 14px;
            color: rgba(255,255,255,0.9);
            text-shadow: 0 1px 4px rgba(0,0,0,0.5);
        }

        /* Category Section */
        .category-section {
            padding: 0;
            background: transparent;
            margin-bottom: 20px;
        }



        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: #0D47A1;
            margin-bottom: 16px;
        }

        .category-chips {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            padding: 8px 20px 24px;
            justify-content: flex-start;
            /* Prevent scrollbar from interfering */
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .category-chips::-webkit-scrollbar {
            display: none;
        }

        .category-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 30px;
            border: 1.5px solid rgba(21, 101, 192, 0.2);
            background: white;
            color: #1565C0;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(13, 71, 161, 0.06);
        }

        .category-chip:hover {
            transform: translateY(-3px);
            border-color: #1565C0;
            background: #f8fbff;
            box-shadow: 0 8px 16px rgba(13, 71, 161, 0.12);
        }

        .category-chip.active {
            background: linear-gradient(135deg, #1565C0, #0D47A1);
            color: white;
            border-color: transparent;
            box-shadow: 0 8px 20px rgba(13, 71, 161, 0.3);
            transform: translateY(-1px);
        }

        .category-chip i {
            font-size: 18px;
        }

        /* Products Section */
        .products-section {
            margin: 0 20px;
            animation: fadeInUp 1s ease-out 0.5s both;
        }

        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .product-count {
            padding: 6px 12px;
            background: rgba(25, 118, 210, 0.1);
            border: 1px solid rgba(25, 118, 210, 0.3);
            border-radius: 20px;
            font-size: 12px;
            color: #1976D2;
            font-weight: 600;
        }

        /* Product Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
            padding: 0 16px;
            margin-bottom: 100px;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            animation: fadeInUp 0.6s ease-out both;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .product-image {
            position: relative;
            height: 180px;
            overflow: hidden;
        }

        .product-image img {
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
            color: white;
            font-size: 10px;
            font-weight: 600;
            border-radius: 12px;
            z-index: 2;
        }

        .rating-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            padding: 4px 6px;
            background: #FFA000;
            color: white;
            font-size: 10px;
            font-weight: 700;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .rating-badge i {
            font-size: 12px;
        }

        .product-info {
            padding: 12px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .product-name {
            font-size: 13px;
            font-weight: 700;
            color: #0D47A1;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            line-height: 1.3;
        }

        .product-price-container {
            display: inline-block;
            padding: 4px 8px;
            background: #E8F5E8;
            border-radius: 6px;
            margin-top: auto;
            width: max-content;
        }

        .product-price {
            color: #2E7D32;
            font-size: 12px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
        }

        /* Loading Grid */
        .loading-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
            padding: 0 16px;
        }

        .loading-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .loading-image {
            height: 180px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .loading-info {
            padding: 12px;
        }

        .loading-bar {
            height: 16px;
            background: #f0f0f0;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .loading-bar.short {
            width: 60%;
            height: 12px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: #BBDEFB;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #1976D2;
            font-size: 40px;
        }

        .empty-title {
            font-size: 20px;
            font-weight: 700;
            color: #0D47A1;
            margin-bottom: 8px;
        }

        .empty-subtitle {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                gap: 12px;
            }

            .loading-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                gap: 12px;
            }

            .welcome-section {
                margin: 16px;
                padding: 20px;
            }

            .welcome-title {
                font-size: 20px;
            }

            .image-slider {
                height: 180px;
                margin: 16px;
                border-radius: 16px;
            }

            .slider-card {
                min-width: 250px;
                height: 140px;
            }

            .carousel-controls {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }

            .carousel-prev {
                left: 8px;
            }

            .carousel-next {
                right: 8px;
            }

            .carousel-indicators {
                bottom: 10px;
            }

            .carousel-indicator {
                width: 6px;
                height: 6px;
            }

            .top-nav {
                display: flex;
                overflow-x: auto;
                white-space: nowrap;
                padding: 10px 5%;
                -webkit-overflow-scrolling: touch;
                align-items: center;
                justify-content: flex-start;
            }
            .top-nav::-webkit-scrollbar {
                display: none;
            }
            .top-nav > div {
                flex-shrink: 0;
            }
            .top-nav > div:first-child {
                display: none;
            }

            .main-header {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
                padding: 15px 5%;
            }

            .main-header > a {
                order: 1;
                flex: 0 0 auto;
            }

            .main-header > div:last-child {
                position: static;
                order: 2;
                margin-right: 0 !important;
            }

            .main-header > div:nth-child(2) {
                order: 3;
                flex: 0 0 100% !important;
            }

            .app-bar-filters {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 12px 16px;
            }

            .price-range {
                flex-direction: column;
                gap: 6px;
            }

            .price-range span {
                display: none;
            }

            .chat-fab {
                width: 50px;
                height: 50px;
                right: 16px;
                bottom: 84px;
                font-size: 18px;
            }

            .filter-fab {
                width: 50px;
                height: 50px;
                right: 16px;
                bottom: 20px;
                font-size: 18px;
            }

            .filter-popup-overlay {
                padding: 12px;
            }

            .filter-popup {
                border-radius: 14px;
            }

            .filter-popup-title {
                font-size: 16px;
            }

            .filter-popup-body {
                padding: 14px;
            }

            .price-filter-panel {
                gap: 10px;
            }

            .quick-price-filters {
                gap: 6px;
            }

            .quick-price-btn {
                font-size: 11px;
                padding: 7px 10px;
            }

            .price-filter-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .price-filter-controls .price-input {
                max-width: none;
                width: 100%;
            }

            .price-filter-divider {
                display: none;
            }

            .price-filter-actions {
                margin-left: 0;
                width: 100%;
            }

            .price-filter-btn {
                flex: 1;
            }
        }

        @media (max-width: 480px) {
            .image-slider {
                height: 160px;
                margin: 12px 0;
            }
            .slider-card {
                min-width: 200px;
                height: 120px;
            }

            .products-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                padding: 0 8px;
            }

            .loading-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                padding: 0 8px;
            }

            .product-card {
                border-radius: 12px;
            }



            .welcome-content {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }

            .category-section, .products-section {
                margin: 0 16px 24px;
            }

            .app-bar-content {
                grid-template-columns: 1fr;
                gap: 8px;
                text-align: center;
            }

            .app-bar-left {
                justify-self: center;
            }

            .app-bar-right {
                gap: 6px;
            }

            .app-bar-filters {
                padding: 10px 12px;
            }

            .filter-select, .price-input {
                padding: 4px 8px;
                font-size: 11px;
            }

            .quick-price-btn {
                width: 100%;
                text-align: center;
            }

            .filter-popup-grid {
                grid-template-columns: 1fr;
            }

            .image-slider {
                height: 150px;
                margin: 12px;
                border-radius: 12px;
            }

            .slider-card {
                min-width: 200px;
                height: 110px;
                border-radius: 12px;
            }

            .slider-title {
                font-size: 14px;
            }

            .slider-subtitle {
                font-size: 11px;
            }

            .carousel-controls {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .carousel-prev {
                left: 6px;
            }

            .carousel-next {
                right: 6px;
            }

            .carousel-indicators {
                bottom: 8px;
                gap: 6px;
            }

            .carousel-indicator {
                width: 5px;
                height: 5px;
            }
        }

        /* Refresh Indicator */
        .refresh-indicator {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .refresh-indicator.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Shopee-like Header -->
        <div class="header-wrapper">
            <!-- Top Nav -->
            <div class="top-nav">
                <div style="display: flex; gap: 15px;">
                    <a href="javascript:void(0)" id="navSellerCentre" onclick="handleSellerCentreAccess()" class="nav-pill" style="display: none;"><i class="fas fa-store"></i> Seller Centre</a>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <a href="/notifications" id="navNotifikasi" class="nav-pill"><i class="fas fa-bell"></i> Notifikasi</a>
                    <a href="javascript:void(0)" id="navJanjiTemu" onclick="openAppointmentModal()" class="nav-pill" style="display: none;"><i class="fas fa-calendar-alt"></i> Janji Temu</a>
                    <div id="authLinks" style="display: flex; gap: 8px; align-items: center; margin-left: 12px;">
                        <a href="/login" class="nav-btn nav-btn-outline">Log In</a>
                        <a href="/register" class="nav-btn nav-btn-solid">Daftar</a>
                    </div>
                    <div id="userMenu" style="display: none; align-items: center; gap: 8px; cursor: pointer;">
                        <div id="userAvatar"><i class="fas fa-user-circle" style="font-size: 18px;"></i></div>
                        <div id="userName" style="font-weight: 500;"></div>
                    </div>
                </div>
            </div>

            <!-- Main Header -->
            <div class="main-header">
                <!-- Logo -->
                <a href="/" style="text-decoration: none; color: white;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <img src="/images/logo-full-iwakmart.png" alt="IwakMart" style="height: 65px; max-width: 100%; object-fit: contain; border-radius: 8px;">
                    </div>
                </a>

                <!-- Search Bar -->
                <div style="flex: 1; display: flex; flex-direction: column;">
                    <div class="search-wrapper">
                        <input type="text" id="searchInput" placeholder="Cari ikan, udang, atau produk lainnya...">
                        <button id="clearSearch" style="display: none; background: transparent; border: none; color: #999; padding: 0 10px; cursor: pointer;">
                            <i class="fas fa-times"></i>
                        </button>
                        <button class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <!-- Popular searches -->
                    <div style="display: flex; gap: 15px; margin-top: 5px; font-size: 12px; color: rgba(255,255,255,0.9);">
                    </div>
                </div>

                <!-- Cart -->
                <div style="margin-right: 15px;">
                    <a href="javascript:void(0)" onclick="requireAuth(() => window.location.href='/cart')" id="cartButton" class="cart-icon-wrapper">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-badge hidden" id="cartBadge">0</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">

            <!-- Interactive Image Carousel -->
            <div class="image-slider">
                <div class="swiper" id="imageCarousel">
                    <div class="swiper-wrapper">
                        <!-- First set of slides -->
                        <div class="swiper-slide">
                            <img src="/images/foto pasar ikan segar.jpg" alt="Pasar Ikan Segar">
                            <div class="slider-overlay"></div>
                            <div class="slider-content">
                                <div class="slider-title">🐟 Pasar Ikan Segar</div>
                                <div class="slider-subtitle">Dapatkan ikan segar setiap hari</div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <img src="/images/foto ikan premium.jpg" alt="Ikan Premium">
                            <div class="slider-overlay"></div>
                            <div class="slider-content">
                                <div class="slider-title">⭐ Ikan Premium</div>
                                <div class="slider-subtitle">Kualitas terbaik untuk keluarga</div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <img src="/images/foto seafood berkualitas.jpg" alt="Seafood Berkualitas">
                            <div class="slider-overlay"></div>
                            <div class="slider-content">
                                <div class="slider-title">🦐 Seafood Berkualitas</div>
                                <div class="slider-subtitle">Beragam pilihan ikan laut</div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <img src="/images/foto tambak.jpeg" alt="Tambak Ikan">
                            <div class="slider-overlay"></div>
                            <div class="slider-content">
                                <div class="slider-title">🏞️ Tambak Ikan</div>
                                <div class="slider-subtitle">Langsung dari peternak ikan</div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <img src="/images/foto ikan laut segarjpg.jpg" alt="Ikan Laut Segar">
                            <div class="slider-overlay"></div>
                            <div class="slider-content">
                                <div class="slider-title">🌊 Ikan Laut Segar</div>
                                <div class="slider-subtitle">Hasil tangkapan nelayan</div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <img src="/images/foto udang segar.-2.jpg" alt="Udang Segar">
                            <div class="slider-overlay"></div>
                            <div class="slider-content">
                                <div class="slider-title">🦐 Udang Segar</div>
                                <div class="slider-subtitle">Udang berkualitas tinggi</div>
                            </div>
                        </div>
                    </div>
                    <!-- Add Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
            </div>





            <!-- Category Section -->
            <div class="category-section" style="margin-top: -10px; padding-top: 0;">
                <div class="category-chips" id="categoryChipsContainer">
                    <!-- Categories will be loaded here dynamically -->
                </div>
            </div>

            <!-- Search Results Info -->
            <div class="search-results-info" id="searchResultsInfo"></div>

            <!-- Products Section -->
            <div class="products-section">

                <!-- Loading State -->
                <div class="loading-grid" id="loadingGrid">
                    <!-- Loading cards will be generated by JavaScript -->
                </div>

                <!-- Products Grid -->
                <div class="products-grid" id="productsGrid" style="display: none;">
                    <!-- Products will be loaded here -->
                </div>

                <!-- Infinite Scroll Indicator -->
                <div id="infiniteScrollLoader" style="display: none; justify-content: center; align-items: center; padding: 24px 0 60px; gap: 10px; color: #1565C0; font-weight: 600; font-size: 14px;">
                    <i class="fas fa-circle-notch fa-spin"></i> Memuat produk lainnya...
                </div>
                <div id="infiniteScrollEnd" style="display: none; text-align: center; padding: 24px 0 60px; color: #64748B; font-weight: 500; font-size: 14px;">
                    <span style="display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fas fa-check-circle" style="color: #10B981;"></i> Semua produk telah ditampilkan
                    </span>
                </div>

                <!-- Empty State -->
                <div class="empty-state" id="emptyState" style="display: none;">
                    <div class="empty-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="empty-title">Tidak Ada Produk</div>
                    <div class="empty-subtitle">Tidak ada produk dalam kategori ini.<br>Coba pilih kategori lain.</div>
                </div>
            </div>
        </div>

        <!-- Refresh Indicator -->
        <div class="refresh-indicator" id="refreshIndicator">
            <div class="spinner"></div>
            <div style="margin-top: 10px; text-align: center; color: #666;">Memuat ulang...</div>
        </div>

        <button type="button" class="chat-fab" id="openRealtimeChat" title="Chat Realtime" style="display: none;">
            <i class="fas fa-comments"></i>
            <span class="chat-fab-badge hidden" id="chatFabBadge">0</span>
        </button>

        <button type="button" class="filter-fab" id="openFilterPopup" title="Filter Produk" style="display: none;">
            <i class="fas fa-sliders-h"></i>
        </button>

        <!-- Appointment Modal -->
        <div class="appointment-modal-overlay" id="appointmentModalOverlay" onclick="closeAppointmentModalOnOverlay(event)">
            <div class="appointment-modal" id="appointmentModalCard">
                <div class="appointment-modal-header">
                    <h3 class="appointment-modal-title">Layanan Janji Temu</h3>
                    <button type="button" class="appointment-modal-close" onclick="closeAppointmentModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="appointment-modal-body">
                    <div class="appointment-banner">
                        <div style="flex: 1;">
                            <div class="appointment-banner-title">Jadwalkan Janji Temu</div>
                            <div class="appointment-banner-subtitle">Silakan pilih jenis janji temu di bawah sesuai dengan peran atau kebutuhan operasional Anda.</div>
                        </div>
                        <div class="appointment-banner-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                    
                    <h4 style="color: #0D47A1; font-size: 16px; font-weight: 700; margin-bottom: 14px;">Pilih Kategori Janji</h4>
                    
                    <a href="#" onclick="handleAppointmentRoleTap(event, 'collector')" class="appointment-role-card" style="border-left: 4px solid #1976D2;">
                        <div class="appointment-role-icon" style="background: rgba(25, 118, 210, 0.1); color: #1976D2;">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="appointment-role-content">
                            <div class="appointment-role-title" style="color: #0D47A1;">Janji Pengepul</div>
                            <div class="appointment-role-desc">Kelola dan atur jadwal penjemputan hasil tangkapan Anda sebagai Pengepul.</div>
                        </div>
                        <div class="appointment-role-arrow" style="background: rgba(25, 118, 210, 0.08); color: #1976D2;">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                    
                    <a href="#" onclick="handleAppointmentRoleTap(event, 'farmer')" class="appointment-role-card" style="border-left: 4px solid #2E7D32;">
                        <div class="appointment-role-icon" style="background: rgba(46, 125, 50, 0.1); color: #2E7D32;">
                            <i class="fas fa-water"></i>
                        </div>
                        <div class="appointment-role-content">
                            <div class="appointment-role-title" style="color: #1B5E20;">Janji Petani Tambak</div>
                            <div class="appointment-role-desc">Akses dashboard informasi petani tambak dan kelola operasional tambak Anda.</div>
                        </div>
                        <div class="appointment-role-arrow" style="background: rgba(46, 125, 50, 0.08); color: #2E7D32;">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="filter-popup-overlay" id="filterPopupOverlay">
            <div class="filter-popup" id="filterPopupCard" role="dialog" aria-modal="true" aria-label="Filter Produk">
                <div class="filter-popup-header">
                    <h3 class="filter-popup-title">Filter Produk</h3>
                    <button type="button" class="filter-popup-close" id="closeFilterPopup" aria-label="Tutup">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="filter-popup-body">
                    <div class="filter-popup-grid">
                        <div class="filter-group">
                            <label>Habitat:</label>
                            <select id="searchJenisIkan" class="filter-select">
                                <option value="">Semua</option>
                                <option value="ikan air tawar">Ikan Air Tawar</option>
                                <option value="ikan air laut">Ikan Air Laut</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Kategori:</label>
                            <select id="searchKategori" class="filter-select">
                                <option value="">Semua</option>
                            </select>
                        </div>
                    </div>

                    <div class="price-filter-panel">
                        <div class="quick-price-filters" id="quickPriceFilters">
                            <button type="button" class="quick-price-btn active" data-mode="all">Semua</button>
                            <button type="button" class="quick-price-btn" data-mode="fish-cheapest">Ikan Termurah</button>
                            <button type="button" class="quick-price-btn" data-mode="shrimp-cheapest">Udang Termurah</button>
                            <button type="button" class="quick-price-btn" data-mode="other-cheapest">Lainnya Termurah</button>
                        </div>

                        <div class="price-filter-controls">
                            <input type="number" id="minPrice" placeholder="Harga min (contoh 5000)" class="price-input">
                            <span class="price-filter-divider">sampai</span>
                            <input type="number" id="maxPrice" placeholder="Harga max (contoh 9000)" class="price-input">
                            <div class="price-filter-actions">
                                <button type="button" id="applyPriceFilter" class="price-filter-btn apply">Terapkan</button>
                                <button type="button" id="resetPriceFilter" class="price-filter-btn reset">Reset</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let products = [];
        let isLoading = true;
        let selectedCategoryId = null;
        let currentSearchKeyword = '';
        let searchTimeout = null;
        let categories = [];
        let quickPriceFilterMode = 'all';
        let appliedMinPrice = null;
        let appliedMaxPrice = null;
        
        // Infinite scroll state variables
        let visibleCount = 8;
        let renderedCount = 0;
        let isScrollingLoading = false;

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Fishmarket page initialized');
            console.log('Auth.js getToken function available:', typeof getToken === 'function');

            generateLoadingCards();
            checkAuthenticationStatus();
            fetchCategories();
            fetchProducts();
            loadCartCount(); // Load cart count on page load
            loadQuickActions(); // Load role-based quick actions
            initializeSearchFeatures(); // Initialize search functionality
            initializeNavigationActions(); // Initialize navigation actions
            initializeCarousel(); // Initialize image carousel
            initializeInfiniteScroll(); // Initialize infinite scroll
            initializeRealtimeChatLauncher(); // Initialize realtime chat launcher
        });

        function initializeRealtimeChatLauncher() {
            if (!window.IwakMartRealtimeChat) {
                console.warn('Realtime chat script belum tersedia.');
                return;
            }

            window.IwakMartRealtimeChat.initialize({
                launcherButtonId: 'openRealtimeChat',
                launcherBadgeId: 'chatFabBadge',
                panelTitle: 'Chat Realtime',
                emptyStateText: 'Percakapan akan muncul setelah chat dari detail produk.'
            });
        }

        async function handleSellerCentreAccess() {
            const token = getToken();
            if (!token) {
                window.location.href = '/login';
                return;
            }
            
            try {
                const response = await fetch('/api/user', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });
                if (response.ok) {
                    const data = await response.json();
                    const realUser = data.data || data;
                    
                    let roles = [];
                    if (Array.isArray(realUser.roles)) {
                        roles = realUser.roles.map(r => typeof r === 'string' ? r : (r.name || ''));
                    }
                    if (realUser.primary_role) roles.push(realUser.primary_role);
                    if (realUser.role) roles.push(realUser.role);
                    
                    if (roles.includes('penjual_biasa') || roles.includes('admin_web') || realUser.is_seller) {
                        window.location.href = '/seller/dashboard';
                        return;
                    }
                }
            } catch (e) {
                console.warn('API check failed');
            }

            window.location.href = '/upgrade-role';
        }

        // Load role-based quick actions
        async function loadQuickActions() {
            try {
                const token = getToken();
                if (!token) return;

                const response = await fetch('/api/user', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const userData = await response.json();
                    const user = userData.data || userData;
                    displayQuickActions(user);
                }
            } catch (error) {
                console.error('Error loading user data for quick actions:', error);
            }
        }

        // Quick actions have been completely removed

        // Generate loading cards
        function generateLoadingCards() {
            const loadingGrid = document.getElementById('loadingGrid');
            loadingGrid.innerHTML = '';

            for (let i = 0; i < 6; i++) {
                const loadingCard = document.createElement('div');
                loadingCard.className = 'loading-card';
                loadingCard.innerHTML = `
                    <div class="loading-image">
                        <div class="spinner"></div>
                    </div>
                    <div class="loading-info">
                        <div class="loading-bar"></div>
                        <div class="loading-bar short"></div>
                    </div>
                `;
                loadingGrid.appendChild(loadingCard);
            }
        }

        // Fetch categories from API
        async function fetchCategories() {
            try {
                const token = getToken();

                const headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                };

                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }

                const response = await fetch('/api/categories?include_product_count=true', {
                    method: 'GET',
                    headers: headers
                });

                if (response.ok) {
                    const data = await response.json();
                if (data.success && data.data) {
                    categories = data.data; // Store categories globally
                    displayCategories(data.data);
                    populateSearchCategoryFilter(data.data);
                }
            } else {
                console.error('Failed to fetch categories');
            }
        } catch (error) {
            console.error('Error fetching categories:', error);
        }
    }

    // Display categories in filter section
        function displayCategories(categories) {
            const container = document.getElementById('categoryChipsContainer');
            if (!container) return;

            // Start with 'Semua Produk'
            let html = `
                <div class="category-chip ${selectedCategoryId === null ? 'active' : ''}" onclick="filterProducts(null)">
                    <span>Semua Produk</span>
                </div>
            `;

            // Append each category from API
            categories.forEach(category => {
                const isActive = selectedCategoryId === category.id ? 'active' : '';
                
                html += `
                    <div class="category-chip ${isActive}" onclick="filterProducts(${category.id})">
                        <span>${category.nama}</span>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        // Fetch products from API
        async function fetchProducts() {
            try {
                // Get auth token from auth.js
                const token = getToken();

                const headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                };

                // Add Authorization header if token exists
                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }

                const response = await fetch('/api/products?per_page=9999', {
                    method: 'GET',
                    headers: headers
                });

                if (response.ok) {
                    const data = await response.json();
                    products = extractProductsFromResponse(data);
                    isLoading = false;
                    displayProducts();
                } else {
                    throw new Error('Gagal memuat produk');
                }
            } catch (error) {
                console.error('Error fetching products:', error);
                isLoading = false;
                showError('Gagal memuat produk: ' + error.message);
                displayProducts();
            }
        }

        // Display products
        function displayProducts(resetPagination = true) {
            const loadingGrid = document.getElementById('loadingGrid');
            const productsGrid = document.getElementById('productsGrid');
            const emptyState = document.getElementById('emptyState');
            const scrollLoader = document.getElementById('infiniteScrollLoader');
            const scrollEnd = document.getElementById('infiniteScrollEnd');
            
            loadingGrid.style.display = 'none';

            const filteredProducts = getFilteredProducts();

            if (resetPagination) {
                visibleCount = 8;
                renderedCount = 0;
                productsGrid.innerHTML = '';
                if (scrollEnd) scrollEnd.style.display = 'none';
            }

            if (filteredProducts.length === 0) {
                productsGrid.style.display = 'none';
                emptyState.style.display = 'block';
                if (scrollLoader) scrollLoader.style.display = 'none';
                if (scrollEnd) scrollEnd.style.display = 'none';
            } else {
                emptyState.style.display = 'none';
                productsGrid.style.display = 'grid';

                // Slice the products we want to display
                const productsToDisplay = filteredProducts.slice(renderedCount, visibleCount);
                
                productsToDisplay.forEach((product, index) => {
                    // Use index for animation delay of only the newly added items
                    const productCard = createProductCard(product, index);
                    productsGrid.appendChild(productCard);
                });

                renderedCount = Math.min(visibleCount, filteredProducts.length);
                
                // Show/hide loaders and end of list message
                if (scrollLoader) scrollLoader.style.display = 'none';
                
                if (renderedCount >= filteredProducts.length) {
                    if (scrollEnd && filteredProducts.length > 8) {
                        scrollEnd.style.display = 'block';
                    } else if (scrollEnd) {
                        scrollEnd.style.display = 'none';
                    }
                } else {
                    if (scrollEnd) scrollEnd.style.display = 'none';
                }
            }
        }

        // Normalize products payload from multiple API response shapes.
        function extractProductsFromResponse(responseData) {
            if (!responseData || responseData.success !== true) {
                return [];
            }

            // Current index response: { success, data: [ ...items ], meta: {...} }
            if (Array.isArray(responseData.data)) {
                return responseData.data;
            }

            // Legacy paginated response: { success, data: { data: [ ...items ] } }
            if (Array.isArray(responseData.data?.data)) {
                return responseData.data.data;
            }

            // Search response: { success, data: { products: { data: [ ...items ] } } }
            if (Array.isArray(responseData.data?.products?.data)) {
                return responseData.data.products.data;
            }

            // Search fallback if products is already an array.
            if (Array.isArray(responseData.data?.products)) {
                return responseData.data.products;
            }

            return [];
        }

        // Get filtered products
        function getFilteredProducts() {
            let filteredProducts = Array.isArray(products) ? [...products] : [];

            if (selectedCategoryId !== null && selectedCategoryId !== '') {
                filteredProducts = filteredProducts.filter((product) => {
                    return String(product.kategori_id) === String(selectedCategoryId);
                });
            }

            if (appliedMinPrice !== null) {
                filteredProducts = filteredProducts.filter((product) => {
                    return getProductComparablePrice(product) >= appliedMinPrice;
                });
            }

            if (appliedMaxPrice !== null) {
                filteredProducts = filteredProducts.filter((product) => {
                    return getProductComparablePrice(product) <= appliedMaxPrice;
                });
            }

            // Filter by Habitat (Jenis Ikan) select in filter popup
            const searchJenisIkan = document.getElementById('searchJenisIkan');
            if (searchJenisIkan && searchJenisIkan.value) {
                filteredProducts = filteredProducts.filter((product) => {
                    return String(product.jenis_ikan).toLowerCase() === String(searchJenisIkan.value).toLowerCase();
                });
            }

            // Filter by Kategori select in filter popup (if selectedCategoryId is not already filtering it)
            const searchKategori = document.getElementById('searchKategori');
            if (searchKategori && searchKategori.value && (selectedCategoryId === null || selectedCategoryId === '')) {
                filteredProducts = filteredProducts.filter((product) => {
                    return String(product.kategori_id) === String(searchKategori.value);
                });
            }

            if (quickPriceFilterMode !== 'all') {
                const targetGroup = quickPriceFilterMode === 'fish-cheapest'
                    ? 'ikan'
                    : quickPriceFilterMode === 'shrimp-cheapest'
                        ? 'udang'
                        : 'lainnya';

                filteredProducts = filteredProducts
                    .filter((product) => getProductTypeGroup(product) === targetGroup)
                    .sort((a, b) => getProductComparablePrice(a) - getProductComparablePrice(b));
            }

            return filteredProducts;
        }

        function getActiveVariants(product) {
            if (!product || !Array.isArray(product.variants)) {
                return [];
            }

            return product.variants.filter((variant) => !!variant && variant.aktif !== false);
        }

        function getProductPriceDisplay(product) {
            const activeVariants = getActiveVariants(product)
                .map((variant) => Number(variant.harga || 0))
                .filter((price) => Number.isFinite(price) && price >= 0);

            if (activeVariants.length === 0) {
                return `Rp ${new Intl.NumberFormat('id-ID').format(product.harga || 0)}`;
            }

            const minPrice = Math.min(...activeVariants);
            const maxPrice = Math.max(...activeVariants);
            const format = (value) => new Intl.NumberFormat('id-ID').format(value);

            if (minPrice === maxPrice) {
                return `Rp ${format(minPrice)}`;
            }

            return `Rp ${format(minPrice)} - Rp ${format(maxPrice)}`;
        }

        function getProductComparablePrice(product) {
            const activeVariants = getActiveVariants(product)
                .map((variant) => Number(variant.harga || 0))
                .filter((price) => Number.isFinite(price) && price >= 0);

            if (activeVariants.length > 0) {
                return Math.min(...activeVariants);
            }

            const fallbackPrice = Number(product?.harga || 0);
            return Number.isFinite(fallbackPrice) && fallbackPrice >= 0 ? fallbackPrice : 0;
        }

        function getProductTypeGroup(product) {
            const typeHint = [
                product?.nama,
                product?.jenis_ikan,
                product?.kategori?.nama,
                product?.kategori_nama
            ]
                .filter(Boolean)
                .join(' ')
                .toLowerCase();

            if (typeHint.includes('udang') || typeHint.includes('shrimp') || typeHint.includes('prawn')) {
                return 'udang';
            }

            const otherKeywords = ['cumi', 'sotong', 'kepiting', 'kerang', 'lobster', 'rajungan', 'gurita', 'rumput laut'];
            if (otherKeywords.some((keyword) => typeHint.includes(keyword))) {
                return 'lainnya';
            }

            return 'ikan';
        }

        // Infinite Scroll Initialization and Loader
        function initializeInfiniteScroll() {
            window.addEventListener('scroll', function() {
                if (isLoading || isScrollingLoading) return;
                
                // Trigger when user is within 180px of the bottom
                if ((window.innerHeight + window.scrollY) >= document.documentElement.scrollHeight - 180) {
                    loadMoreProducts();
                }
            });
        }

        function loadMoreProducts() {
            const filteredProducts = getFilteredProducts();
            if (visibleCount < filteredProducts.length) {
                isScrollingLoading = true;
                
                const scrollLoader = document.getElementById('infiniteScrollLoader');
                if (scrollLoader) scrollLoader.style.display = 'flex';
                
                // Premium simulated delay of 400ms for smooth feedback
                setTimeout(() => {
                    visibleCount += 8;
                    displayProducts(false); // Render next chunk
                    isScrollingLoading = false;
                }, 400);
            }
        }

        // Create product card
        function createProductCard(product, index) {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.style.animationDelay = `${index * 0.1}s`;

            // Normalize gambar payload because API may return array, JSON string, or plain string.
            const productImages = normalizeProductImages(product.gambar);

            let poster = getNoImagePlaceholder(280, 180, 'No Image');
            if (product.main_image_url) {
                // Use main_image_url which should be properly constructed by backend
                poster = resolveImageUrl(product.main_image_url, 280, 180, 'No Image');
            } else if (productImages.length > 0) {
                // Fallback to manual path construction for deployment compatibility
                poster = resolveImageUrl(productImages[0], 280, 180, 'No Image');
            }

            const rating = parseFloat(product.rating_rata || 0);
            const priceDisplay = getProductPriceDisplay(product);

            // Generate stars HTML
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

            // Resolve category name like Flutter's _resolveCategoryName
            let fishType = product.jenis_ikan || '-';
            if (product.kategori_id && typeof categories !== 'undefined' && categories.length > 0) {
                const matchedCategory = categories.find(c => String(c.id) === String(product.kategori_id));
                if (matchedCategory && matchedCategory.nama) {
                    fishType = matchedCategory.nama;
                }
            }

            card.innerHTML = `
                <div class="product-image">
                    <img src="${poster}" alt="${product.nama || 'Produk'}"
                         onerror="handleImageError(this, '${productImages[0] || ''}')">
                    <div class="fish-type-badge">${fishType}</div>
                </div>
                <div class="product-info">
                    <div class="product-name">${product.nama || 'Produk Tidak Diketahui'}</div>
                    ${starsHtml}
                    <div class="product-price-container">
                        <span class="product-price">${priceDisplay}</span>
                    </div>
                </div>
            `;

            card.addEventListener('click', () => {
                // Navigate to product detail
                window.location.href = `/product/${product.id}`;
            });

            return card;
        }

        function normalizeProductImages(rawImages) {
            if (window.IwakMartImageUtils?.normalizeImages) {
                return window.IwakMartImageUtils.normalizeImages(rawImages);
            }
            return Array.isArray(rawImages) ? rawImages.filter(Boolean).map(String) : [];
        }

        function resolveImageUrl(imagePath, width = 280, height = 180, label = 'No Image') {
            if (window.IwakMartImageUtils?.resolveImageUrl) {
                return window.IwakMartImageUtils.resolveImageUrl(imagePath, { width, height, label });
            }
            return imagePath || getNoImagePlaceholder(width, height, label);
        }

        // Filter products by category
        function filterProducts(categoryId) {
            selectedCategoryId = categoryId;

            // Re-render categories to update active states
            if (typeof categories !== 'undefined' && categories.length > 0) {
                displayCategories(categories);
            }

            displayProducts();

            // Sync dropdown value
            const searchKategori = document.getElementById('searchKategori');
            if (searchKategori) {
                searchKategori.value = categoryId || '';
            }
            showSearchResultsInfo(currentSearchKeyword, getFilteredProducts().length);
        }

        // Refresh products
        async function refreshProducts() {
            const refreshIndicator = document.getElementById('refreshIndicator');
            refreshIndicator.classList.add('show');

            try {
                await fetchProducts();
            } finally {
                setTimeout(() => {
                    refreshIndicator.classList.remove('show');
                }, 500);
            }
        }

        // Show error message
        function showError(message) {
            // Create and show error alert (implement as needed)
            console.error(message);
        }

        // Show user menu
        function showUserMenu() {
            // Check if user is authenticated first
            const token = getToken();
            if (!token) {
                // User is not authenticated - redirect to login
                window.location.href = '/login';
                return;
            }

            // User is authenticated - redirect to profile page
            window.location.href = '/profile';
        }

        // Perform logout with proper cleanup
        async function performLogout() {
            try {
                // Use auth.js clearAuthToken if available
                if (typeof clearAuthToken === 'function') {
                    clearAuthToken();
                }

                // Also clear manually for backup
                localStorage.removeItem('auth_token');
                sessionStorage.removeItem('auth_token');
                localStorage.removeItem('user_data');
                sessionStorage.removeItem('user_data');

                // Call logout endpoint
                const response = await fetch('/logout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    credentials: 'same-origin'
                });

                // Redirect to login regardless of response
                window.location.href = '/login';
            } catch (error) {
                console.error('Logout error:', error);
                // Clear tokens and redirect anyway
                localStorage.removeItem('auth_token');
                sessionStorage.removeItem('auth_token');
                window.location.href = '/login';
            }
        }

        // Fallback logout function if auth.js not available
        async function fallbackLogout() {
            try {
                const response = await fetch('/logout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    credentials: 'same-origin'
                });

                // Clear any leftover tokens
                localStorage.removeItem('auth_token');
                sessionStorage.removeItem('auth_token');

                // Redirect to login
                window.location.href = '/login';
            } catch (error) {
                console.error('Logout error:', error);
                // Fallback - just redirect to login
                window.location.href = '/login';
            }
        }

        // Check authentication status when page loads
        async function checkAuthenticationStatus() {
            try {
                console.log('Testing auth status...');

                // Get auth token from auth.js
                const token = getToken();
                console.log('Token found:', token ? 'Yes' : 'No');

                // If no token, user is definitely not authenticated
                if (!token) {
                    console.log('No token found - user not authenticated');
                    updateUIForLoggedOut();
                    return;
                }

                const headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                };

                // Try multiple endpoints for better compatibility
                let authData = null;

                // First try /auth-test endpoint
                try {
                    const testResponse = await fetch('/auth-test', {
                        method: 'GET',
                        headers: headers,
                        credentials: 'same-origin'
                    });

                    if (testResponse.ok) {
                        authData = await testResponse.json();
                        console.log('Auth test result:', authData);
                    }
                } catch (testError) {
                    console.log('Auth test endpoint failed, trying /api/user:', testError.message);
                }

                // If /auth-test failed, try /api/user as fallback
                if (!authData || !authData.authenticated) {
                    try {
                        const userResponse = await fetch('/api/user', {
                            method: 'GET',
                            headers: headers,
                            credentials: 'same-origin'
                        });

                        if (userResponse.ok) {
                            const userData = await userResponse.json();
                            // Convert to expected format
                            authData = {
                                authenticated: true,
                                user: userData.data || userData
                            };
                            console.log('User API result:', authData);
                        }
                    } catch (userError) {
                        console.log('User API endpoint also failed:', userError.message);
                    }
                }

                // Check if we got valid authentication data
                if (authData && authData.authenticated && authData.user) {
                    // User is authenticated, update UI
                    handleAuthenticatedUser(authData.user);
                } else {
                    console.log('User not authenticated - no valid auth data');
                    updateUIForLoggedOut();
                }
            } catch (error) {
                console.error('Error checking authentication:', error);
                updateUIForLoggedOut();
            }
        }

        // Handle authenticated user UI updates
        function handleAuthenticatedUser(user) {
            const authLinks = document.getElementById('authLinks');
            const userMenu = document.getElementById('userMenu');
            const userName = document.getElementById('userName');

            if (authLinks) authLinks.style.display = 'none';
            if (userMenu) {
                userMenu.style.display = 'flex';
                userMenu.onclick = showUserMenu;
                userMenu.title = 'Klik untuk melihat profil';
            }
            if (userName) {
                userName.textContent = user.name;
            }

            console.log('User authenticated:', user.name);

            // Show protected elements for authenticated users
            showProtectedElements();

            // Load quick actions based on user role
            // Quick actions removed
        }

        function redirectToLogin() {
            // Show a brief message before redirecting
            const message = document.createElement('div');
            message.style.cssText = `
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 20px 30px;
                border-radius: 12px;
                text-align: center;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
                z-index: 10000;
                font-family: 'Inter', sans-serif;
            `;
            message.innerHTML = `
                <i class="fas fa-lock" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                <strong>Login Required</strong><br>
                <small>Redirecting to login page...</small>
            `;
            document.body.appendChild(message);

            setTimeout(() => {
                window.location.href = '/login';
            }, 1500);
        }

        function updateUIForLoggedOut() {
            const authLinks = document.getElementById('authLinks');
            const userMenu = document.getElementById('userMenu');

            if (authLinks) authLinks.style.display = 'flex';
            if (userMenu) userMenu.style.display = 'none';

            // Hide protected elements for non-authenticated users
            hideProtectedElements();
        }

        function hideProtectedElements() {
            // Hide quick actions section
            // Quick actions section removed

            const chatFab = document.getElementById('openRealtimeChat');
            if (chatFab) chatFab.style.display = 'none';

            const filterFab = document.getElementById('openFilterPopup');
            if (filterFab) filterFab.style.display = 'none';

            const navJanjiTemu = document.getElementById('navJanjiTemu');
            if (navJanjiTemu) navJanjiTemu.style.display = 'none';

            const navSellerCentre = document.getElementById('navSellerCentre');
            if (navSellerCentre) navSellerCentre.style.display = 'none';

            // Notice that cartButton is NOT hidden here anymore, to match e-commerce style
        }

        function showProtectedElements() {
            // Show cart button just in case
            const cartButton = document.getElementById('cartButton');
            if (cartButton) cartButton.style.display = 'block';

            const chatFab = document.getElementById('openRealtimeChat');
            if (chatFab) chatFab.style.display = 'flex';

            const filterFab = document.getElementById('openFilterPopup');
            if (filterFab) filterFab.style.display = 'flex';

            const navJanjiTemu = document.getElementById('navJanjiTemu');
            if (navJanjiTemu) navJanjiTemu.style.display = 'inline-flex';

            const navSellerCentre = document.getElementById('navSellerCentre');
            if (navSellerCentre) navSellerCentre.style.display = 'inline-flex';
        }

        function showLoginButton() {
            // Handled by updateUIForLoggedOut toggling authLinks
        }

        function requireAuth(callback) {
            // Check if user is authenticated
            const token = getToken();
            if (!token) {
                // Show login required message
                const message = document.createElement('div');
                message.style.cssText = `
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
                message.innerHTML = `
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
                        <p style="color: #64748b; margin: 0 0 28px; font-size: 14px; line-height: 1.5;">Silakan masuk ke akun Anda terlebih dahulu untuk mengakses fitur ini.</p>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <button onclick="window.location.href='/login'" class="iwak-login-btn">Masuk Sekarang</button>
                            <button onclick="this.closest('[style*=\\'position: fixed\\']').remove()" class="iwak-cancel-btn">Nanti Saja</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(message);

                // Auto remove message after 5 seconds
                setTimeout(() => {
                    if (message.parentElement) {
                        message.remove();
                    }
                }, 5000);

                return false;
            }

            // User is authenticated, execute callback
            if (callback) callback();
            return true;
        }

        // Load cart count and update badge
        async function loadCartCount() {
            try {
                // Get auth token from auth.js
                const token = getToken();

                // Don't load cart count if user is not authenticated
                if (!token) {
                    return;
                }

                const headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                };

                // Add Authorization header if token exists
                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }

                const response = await fetch('/api/cart', {
                    method: 'GET',
                    headers: headers,
                    credentials: 'same-origin'
                });

                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.data) {
                        const itemCount = data.data.cart ? data.data.cart.item_count : 0;
                        updateCartBadge(itemCount);
                    } else {
                        updateCartBadge(0);
                    }
                } else {
                    // If unauthorized or error, hide badge
                    updateCartBadge(0);
                }
            } catch (error) {
                console.log('Cart loading failed (user might not be logged in):', error);
                updateCartBadge(0);
            }
        }

        // Update cart badge display
        function updateCartBadge(count) {
            const cartBadge = document.getElementById('cartBadge');
            if (count > 0) {
                cartBadge.textContent = count > 99 ? '99+' : count.toString();
                cartBadge.classList.remove('hidden');
            } else {
                cartBadge.classList.add('hidden');
            }
        }

        // Refresh cart count (can be called after adding items)
        function refreshCartCount() {
            loadCartCount();
        }

        // Handle image loading errors with fallback paths
        function handleImageError(img, originalPath) {
            if (window.IwakMartImageUtils?.handleImageError) {
                window.IwakMartImageUtils.handleImageError(img, originalPath, {
                    width: 280,
                    height: 180,
                    label: 'No Image'
                });
                return;
            }
            img.src = getNoImagePlaceholder(280, 180, 'No Image');
        }

        function getNoImagePlaceholder(width = 280, height = 180, label = 'No Image') {
            if (window.IwakMartImageUtils?.getNoImagePlaceholder) {
                return window.IwakMartImageUtils.getNoImagePlaceholder(width, height, label);
            }
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${width}" height="${height}"><rect width="100%" height="100%" fill="#BBDEFB"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#1976D2" font-family="Arial, sans-serif" font-size="16">${label}</text></svg>`;
            return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`;
        }

        // ========================================
        // UTILITY FUNCTIONS
        // ========================================

        // Debounce function to limit rapid function calls
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        function parsePriceInputValue(value) {
            if (value === null || value === undefined || value === '') {
                return null;
            }

            const parsed = Number(value);
            return Number.isFinite(parsed) && parsed >= 0 ? parsed : null;
        }

        function applyPriceRangeFilter(options = {}) {
            const { triggerSearch = true } = options;
            const minPriceInput = document.getElementById('minPrice');
            const maxPriceInput = document.getElementById('maxPrice');

            let minValue = parsePriceInputValue(minPriceInput.value);
            let maxValue = parsePriceInputValue(maxPriceInput.value);

            if (minValue !== null && maxValue !== null && minValue > maxValue) {
                const temp = minValue;
                minValue = maxValue;
                maxValue = temp;
                minPriceInput.value = minValue;
                maxPriceInput.value = maxValue;
            }

            appliedMinPrice = minValue;
            appliedMaxPrice = maxValue;

            if (currentSearchKeyword && triggerSearch) {
                performSearch(currentSearchKeyword);
                return;
            }

            displayProducts();
            if (currentSearchKeyword) {
                showSearchResultsInfo(currentSearchKeyword, getFilteredProducts().length);
            }
        }

        function setQuickPriceFilter(mode, options = {}) {
            const { triggerSearch = true } = options;
            quickPriceFilterMode = mode;

            document.querySelectorAll('.quick-price-btn').forEach((button) => {
                button.classList.toggle('active', button.dataset.mode === mode);
            });

            if (currentSearchKeyword && triggerSearch) {
                performSearch(currentSearchKeyword);
                return;
            }

            displayProducts();
            if (currentSearchKeyword) {
                showSearchResultsInfo(currentSearchKeyword, getFilteredProducts().length);
            }
        }

        function getQuickPriceFilterLabel() {
            if (quickPriceFilterMode === 'fish-cheapest') {
                return 'Ikan Termurah';
            }

            if (quickPriceFilterMode === 'shrimp-cheapest') {
                return 'Udang Termurah';
            }

            if (quickPriceFilterMode === 'other-cheapest') {
                return 'Lainnya Termurah';
            }

            return '';
        }

        // ========================================
        // SEARCH FUNCTIONALITY
        // ========================================

        // Initialize search features
        function initializeSearchFeatures() {
            const searchInput = document.getElementById('searchInput');
            const clearSearch = document.getElementById('clearSearch');
            const searchJenisIkan = document.getElementById('searchJenisIkan');
            const searchKategori = document.getElementById('searchKategori');
            const minPrice = document.getElementById('minPrice');
            const maxPrice = document.getElementById('maxPrice');
            const applyPriceFilter = document.getElementById('applyPriceFilter');
            const resetPriceFilter = document.getElementById('resetPriceFilter');
            const quickPriceButtons = document.querySelectorAll('.quick-price-btn');
            const openFilterPopupButton = document.getElementById('openFilterPopup');
            const closeFilterPopupButton = document.getElementById('closeFilterPopup');
            const filterPopupOverlay = document.getElementById('filterPopupOverlay');
            const filterPopupCard = document.getElementById('filterPopupCard');

            const openFilterPopup = () => {
                filterPopupOverlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            };

            const closeFilterPopup = () => {
                filterPopupOverlay.classList.remove('show');
                document.body.style.overflow = '';
            };

            // Search input with debounce
            searchInput.addEventListener('input', function() {
                const keyword = this.value.trim();

                // Show/hide clear button
                clearSearch.style.display = keyword ? 'block' : 'none';

                // Debounced search
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    performSearch(keyword);
                }, 300);
            });

            // Clear search
            clearSearch.addEventListener('click', function() {
                searchInput.value = '';
                clearSearch.style.display = 'none';
                currentSearchKeyword = '';

                // Reset filters
                searchJenisIkan.value = '';
                searchKategori.value = '';
                minPrice.value = '';
                maxPrice.value = '';
                appliedMinPrice = null;
                appliedMaxPrice = null;
                setQuickPriceFilter('all', { triggerSearch: false });

                // Show all products
                fetchProducts();
                updateSectionTitle('Produk Terbaru');
                hideSearchResultsInfo();
            });

            // Filter changes
            [searchJenisIkan, searchKategori].forEach(element => {
                element.addEventListener('change', function() {
                    // Update active category chips to match dropdown selection!
                    if (element === searchKategori) {
                        selectedCategoryId = searchKategori.value || null;
                        
                        // Update active state of category chips
                        document.querySelectorAll('.category-chip').forEach((chip, index) => {
                            const chipId = chip.dataset.categoryId || (index === 0 ? null : index);
                            chip.classList.toggle('active', String(chipId) === String(selectedCategoryId));
                        });
                    }

                    if (currentSearchKeyword) {
                        performSearch(currentSearchKeyword);
                    } else {
                        displayProducts();
                        showSearchResultsInfo(currentSearchKeyword, getFilteredProducts().length);
                    }
                });
            });

            applyPriceFilter.addEventListener('click', function() {
                applyPriceRangeFilter();
                closeFilterPopup();
            });

            resetPriceFilter.addEventListener('click', function() {
                minPrice.value = '';
                maxPrice.value = '';
                appliedMinPrice = null;
                appliedMaxPrice = null;
                
                // Reset select dropdowns inside the popup as well!
                if (searchJenisIkan) searchJenisIkan.value = '';
                if (searchKategori) searchKategori.value = '';
                
                setQuickPriceFilter('all', { triggerSearch: false });

                if (currentSearchKeyword) {
                    performSearch(currentSearchKeyword);
                } else {
                    displayProducts();
                    showSearchResultsInfo(currentSearchKeyword, getFilteredProducts().length);
                }
            });

            [minPrice, maxPrice].forEach((input) => {
                input.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        applyPriceRangeFilter();
                    }
                });
            });

            quickPriceButtons.forEach((button) => {
                button.addEventListener('click', function() {
                    const mode = button.dataset.mode || 'all';
                    setQuickPriceFilter(mode);
                });
            });

            openFilterPopupButton.addEventListener('click', function() {
                openFilterPopup();
            });

            closeFilterPopupButton.addEventListener('click', function() {
                closeFilterPopup();
            });

            filterPopupOverlay.addEventListener('click', function(e) {
                if (!filterPopupCard.contains(e.target)) {
                    closeFilterPopup();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && filterPopupOverlay.classList.contains('show')) {
                    closeFilterPopup();
                }
            });

            // Enter key search
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const keyword = this.value.trim();
                    if (keyword) {
                        performSearch(keyword);
                    }
                }
            });
        }

        // Populate category filter dropdown
        function populateSearchCategoryFilter(categories) {
            const searchKategori = document.getElementById('searchKategori');
            searchKategori.innerHTML = '<option value="">Semua Kategori</option>';

            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.nama;
                searchKategori.appendChild(option);
            });
        }

        // Perform search with filters
        async function performSearch(keyword) {
            if (!keyword.trim()) {
                currentSearchKeyword = '';
                hideSearchResultsInfo();
                updateSectionTitle('Produk Terbaru');
                fetchProducts();
                return;
            }

            currentSearchKeyword = keyword;

            try {
                showLoadingState();

                const token = getToken();
                const headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                };

                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }

                // Build query parameters
                const params = new URLSearchParams();
                params.append('per_page', '9999');

                // Add filters
                const jenisIkan = document.getElementById('searchJenisIkan').value;
                const kategoriId = document.getElementById('searchKategori').value;
                const minPrice = appliedMinPrice;
                const maxPrice = appliedMaxPrice;

                if (jenisIkan) params.append('jenis_ikan', jenisIkan);
                if (kategoriId) params.append('kategori_id', kategoriId);
                if (minPrice !== null) params.append('min_price', minPrice);
                if (maxPrice !== null) params.append('max_price', maxPrice);

                const queryString = params.toString();
                const url = `/api/products/search/${encodeURIComponent(keyword)}${queryString ? '?' + queryString : ''}`;

                const response = await fetch(url, {
                    method: 'GET',
                    headers: headers
                });

                if (response.ok) {
                    const data = await response.json();
                    if (data.success && data.data) {
                        products = extractProductsFromResponse(data);
                        // Reset category filter since we're searching
                        selectedCategoryId = null;
                        resetCategoryChips();

                        isLoading = false;
                        displayProducts();
                        updateSectionTitle(`Hasil Pencarian "${keyword}"`);
                        showSearchResultsInfo(keyword, getFilteredProducts().length);
                    }
                } else {
                    throw new Error('Pencarian gagal');
                }
            } catch (error) {
                console.error('Error searching products:', error);
                isLoading = false;
                showError('Pencarian gagal: ' + error.message);
                products = [];
                displayProducts();
            }
        }

        // Show loading state
        function showLoadingState() {
            const loadingGrid = document.getElementById('loadingGrid');
            const productsGrid = document.getElementById('productsGrid');

            loadingGrid.style.display = 'grid';
            productsGrid.style.display = 'none';
            isLoading = true;
        }

        // Update section title
        function updateSectionTitle(title) {
            // Disabled: Header was removed per request
        }

        // Show search results info
        function showSearchResultsInfo(keyword, count) {
            const searchResultsInfo = document.getElementById('searchResultsInfo');
            if (!searchResultsInfo) return;

            const activeFilters = [];
            const jenisIkan = document.getElementById('searchJenisIkan')?.value;
            const kategoriId = document.getElementById('searchKategori')?.value;
            const minPrice = appliedMinPrice;
            const maxPrice = appliedMaxPrice;
            const quickFilterLabel = getQuickPriceFilterLabel();

            if (jenisIkan) {
                activeFilters.push(`Habitat: ${jenisIkan}`);
            }
            if (kategoriId) {
                const category = categories.find(c => c.id == kategoriId);
                if (category) {
                    activeFilters.push(`Kategori: ${category.nama}`);
                }
            }
            if (minPrice !== null || maxPrice !== null) {
                let priceFilter = 'Harga: ';
                if (minPrice !== null && maxPrice !== null) {
                    priceFilter += `Rp ${parseInt(minPrice).toLocaleString()} - Rp ${parseInt(maxPrice).toLocaleString()}`;
                } else if (minPrice !== null) {
                    priceFilter += `Min Rp ${parseInt(minPrice).toLocaleString()}`;
                } else if (maxPrice !== null) {
                    priceFilter += `Max Rp ${parseInt(maxPrice).toLocaleString()}`;
                }
                activeFilters.push(priceFilter);
            }

            if (quickFilterLabel) {
                activeFilters.push(`Mode: ${quickFilterLabel}`);
            }

            // Hide the filter results banner if no search term and no active filters/selectedCategory
            if (!keyword && activeFilters.length === 0 && (selectedCategoryId === null || selectedCategoryId === '')) {
                searchResultsInfo.classList.remove('show');
                return;
            }

            let message = '';
            if (keyword) {
                message = `Menampilkan ${count} produk untuk pencarian "${keyword}"`;
            } else {
                message = `Menampilkan ${count} produk`;
            }

            if (activeFilters.length > 0) {
                message += ` dengan filter: ${activeFilters.join(', ')}`;
            }

            searchResultsInfo.textContent = message;
            searchResultsInfo.classList.add('show');
        }

        // Hide search results info
        function hideSearchResultsInfo() {
            const searchResultsInfo = document.getElementById('searchResultsInfo');
            searchResultsInfo.classList.remove('show');
        }

        // Reset category chips
        function resetCategoryChips() {
            document.querySelectorAll('.category-chip').forEach(chip => {
                chip.classList.remove('active');
            });
            // Set "Semua Ikan" as active
            document.querySelector('.category-chip').classList.add('active');
        }

        // ========================================
        // NAVIGATION ACTIONS FUNCTIONALITY
        // ========================================

        // Initialize navigation actions
        function initializeNavigationActions() {
            // Initialize category chip clicks
            initializeCategoryChips();

            // Initialize quick action navigation
            initializeQuickActionNavigation();

            console.log('Navigation actions initialized');
        }

        // Initialize category chips functionality
        function initializeCategoryChips() {
            const categoryChips = document.querySelectorAll('.category-chip');

            categoryChips.forEach((chip, index) => {
                chip.addEventListener('click', (e) => {
                    e.preventDefault();

                    // Remove active class from all chips
                    categoryChips.forEach(c => c.classList.remove('active'));

                    // Add active class to clicked chip
                    chip.classList.add('active');

                    // Get category ID from data attribute or use index
                    const categoryId = chip.dataset.categoryId || (index === 0 ? null : index);

                    // Filter products by category
                    filterProductsByCategory(categoryId);
                });
            });
        }

        // Initialize quick action navigation
        function initializeQuickActionNavigation() {
            // This will be populated when quick actions are loaded
            document.addEventListener('click', (e) => {
                if (e.target.closest('.quick-action-card')) {
                    const card = e.target.closest('.quick-action-card');
                    const href = card.getAttribute('href');

                    if (href && !href.startsWith('#')) {
                        // Add loading state for navigation
                        card.style.opacity = '0.7';
                        card.style.transform = 'scale(0.95)';
                    }
                }
            });
        }

        // Filter products by category (enhanced version)
        function filterProductsByCategory(categoryId) {
            selectedCategoryId = categoryId;

            // Update search results if there's an active search
            if (currentSearchKeyword) {
                performSearch(currentSearchKeyword);
            } else {
                displayProducts();
                showSearchResultsInfo(currentSearchKeyword, getFilteredProducts().length);
            }

            // Sync dropdown value
            const searchKategori = document.getElementById('searchKategori');
            if (searchKategori) {
                searchKategori.value = categoryId || '';
            }

            // Update section title
            const activeChip = document.querySelector('.category-chip.active');
            if (activeChip) {
                const categoryName = activeChip.textContent.trim();
                updateSectionTitle(`Produk ${categoryName}`);
            }
        }

        // ========================================
        // CAROUSEL FUNCTIONALITY
        // ========================================

        let currentSlide = 0;
        let autoScrollInterval;
        let isUserInteracting = false;
        const totalSlides = 6;
        let isDragging = false;
        let startX = 0;
        let currentX = 0;
        let startScrollLeft = 0;

        // Initialize carousel
        function initializeCarousel() {
            new Swiper('#imageCarousel', {
                slidesPerView: 1,
                centeredSlides: false,
                spaceBetween: 0,
                loop: true,
                autoplay: {
                    delay: 3500,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                grabCursor: true,
                effect: 'slide',
            });
        }
        // Appointment Modal Logic
        function openAppointmentModal() {
            document.getElementById('appointmentModalOverlay').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeAppointmentModal() {
            document.getElementById('appointmentModalOverlay').classList.remove('show');
            document.body.style.overflow = '';
        }

        function closeAppointmentModalOnOverlay(event) {
            if (event.target.id === 'appointmentModalOverlay') {
                closeAppointmentModal();
            }
        }

        async function handleAppointmentRoleTap(event, targetRole) {
            event.preventDefault();
            
            try {
                const token = getToken();
                const headers = { 'Accept': 'application/json' };
                if (token) headers['Authorization'] = `Bearer ${token}`;

                const response = await fetch('/auth-test', { headers });
                
                if (response.ok) {
                    const data = await response.json();
                    if (data.authenticated) {
                        const roles = data.roles || [];
                        const roleKey = targetRole === 'collector' ? 'pengepul' : 'pemilik_tambak';
                        
                        if (roles.includes(roleKey)) {
                            window.location.href = targetRole === 'collector' ? '/collector/dashboard' : '/farmer/dashboard';
                        } else {
                            window.location.href = '/upgrade-role?role=' + roleKey;
                        }
                    } else {
                        window.location.href = '/login';
                    }
                } else {
                    window.location.href = '/login';
                }
            } catch (err) {
                console.error('Error handling role tap:', err);
                window.location.href = '/login';
            }
        }

    </script>
</body>
</html>

