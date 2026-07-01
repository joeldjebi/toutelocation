@extends('public.layouts.app')

@section('title', 'Catalogue d\'objets à louer')

@push('styles')
<style>
    .hero {
        background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        color: white;
        padding: 4rem 0 6rem;
        margin-bottom: 0;
        position: relative;
        overflow: hidden;
        min-height: 500px;
        display: flex;
        align-items: center;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(215, 21, 20, 0.85) 0%, rgba(184, 18, 17, 0.75) 100%);
        z-index: 1;
    }
    .hero-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        text-align: center;
        position: relative;
        z-index: 2;
        animation: fadeInDown 0.8s ease-out;
        width: 100%;
    }
    .hero-search-container {
        max-width: 1200px;
        margin: 2rem auto 0;
        padding: 0 1.5rem;
        position: relative;
        z-index: 2;
        animation: fadeInUp 0.8s ease-out 0.3s both;
        width: 100%;
    }
    .hero-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
    }
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .hero h1 {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .hero p {
        font-size: 1.125rem;
        opacity: 0.95;
        font-weight: 300;
        text-shadow: 0 1px 5px rgba(0,0,0,0.2);
        margin-bottom: 0;
    }
    .filters {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        margin-bottom: 1.5rem;
        border: 1px solid #f0f0f0;
        backdrop-filter: blur(10px);
    }
    .filters-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }
    .form-group label {
        font-weight: 500;
        color: #2d3748;
        margin-bottom: 0.375rem;
        font-size: 0.8125rem;
    }
    .form-control {
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.625rem 0.875rem;
        transition: all 0.2s;
        font-size: 0.875rem;
    }
    .form-control:focus {
        border-color: #d71514;
        box-shadow: 0 0 0 3px rgba(215, 21, 20, 0.1);
        outline: none;
    }
    @media (max-width: 1200px) {
        .filters-row {
            grid-template-columns: 1fr 1fr;
        }
    }
    @media (max-width: 768px) {
        .filters-row {
            grid-template-columns: 1fr;
        }
        .hero {
            padding: 3rem 0 4rem;
            min-height: 400px;
        }
        .hero h1 {
            font-size: 1.75rem;
        }
        .hero p {
            font-size: 0.9375rem;
        }
        .hero-search-container {
            margin-top: 1.5rem;
        }
    }
    .objets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
    }
    .objet-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #f0f0f0;
        position: relative;
        animation: fadeInUp 0.6s ease-out;
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .objet-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 32px rgba(215, 21, 20, 0.2);
        border-color: #d71514;
    }
    .objet-card:hover .objet-prix {
        color: #b81211;
        transform: scale(1.05);
    }
    .objet-image {
        width: 100%;
        height: 180px;
        object-fit: contain;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    .objet-rating-badge {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.625rem;
        background: linear-gradient(135deg, rgba(254, 243, 199, 0.98) 0%, rgba(251, 191, 36, 0.95) 100%);
        border-radius: 6px;
        z-index: 10;
        backdrop-filter: blur(4px);
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
        transition: all 0.3s ease;
        animation: slideInLeft 0.5s ease-out;
    }
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .objet-card:hover .objet-rating-badge {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
    }
    .objet-rating-badge .rating-star {
        color: #f59e0b;
        font-size: 0.75rem;
        animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.2);
            opacity: 0.8;
        }
    }
    .objet-rating-badge .rating-score {
        color: #92400e;
        font-size: 0.6875rem;
        font-weight: 600;
    }
    .objet-rating-badge .rating-count {
        color: #92400e;
        font-size: 0.625rem;
    }
    .objet-card:hover .objet-image {
        transform: scale(1.08);
        filter: brightness(1.1) saturate(1.1);
    }
    .objet-card-body {
        padding: 1.25rem;
    }
    .objet-categorie {
        font-size: 0.75rem;
        color: #718096;
        margin-bottom: 0.5rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .objet-nom {
        font-size: 1.0625rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.625rem;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .objet-prix {
        font-size: 1.375rem;
        font-weight: 700;
        color: #d71514;
        margin-bottom: 1rem;
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .objet-prix-label {
        font-size: 0.8125rem;
        font-weight: 400;
        color: #718096;
    }
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        color: #718096;
    }
    .empty-state i {
        font-size: 4.5rem;
        margin-bottom: 1.5rem;
        opacity: 0.4;
        color: #cbd5e0;
    }
    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 0.75rem;
        color: #2d3748;
    }
    .pagination-wrapper {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin-top: 1.5rem;
        padding: 1.5rem 0;
    }
    .pagination .page-item.active .page-link {
        background-color: #d71514;
        border-color: #d71514;
        color: white;
    }
    .pagination .page-link {
        color: #4a5568;
        border-color: #e2e8f0;
        padding: 0.5rem 0.75rem;
        transition: all 0.2s;
    }
    .pagination .page-link:hover {
        background-color: #f7fafc;
        border-color: #d71514;
        color: #d71514;
    }
    .pagination-info {
        text-align: center;
        color: #718096;
        font-size: 0.875rem;
        margin-top: 1.25rem;
        font-weight: 400;
    }
    .objet-card.selected {
        border: 2px solid #d71514;
        box-shadow: 0 4px 20px rgba(215, 21, 20, 0.25);
        animation: selectedPulse 1.5s ease-in-out infinite;
    }
    @keyframes selectedPulse {
        0%, 100% {
            box-shadow: 0 4px 20px rgba(215, 21, 20, 0.25);
        }
        50% {
            box-shadow: 0 4px 30px rgba(215, 21, 20, 0.4);
        }
    }
    .objet-checkbox {
        position: absolute;
        top: 0rem;
        right: 1rem;
        width: 15px;
        height: 15px;
        cursor: pointer;
        z-index: 15;
        accent-color: #d71514;
        border-radius: 6px;
    }
    .selection-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: white;
        padding: 1.25rem 2rem;
        box-shadow: 0 -4px 16px rgba(0,0,0,0.12);
        display: none;
        z-index: 1000;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #e2e8f0;
    }
    .selection-bar.active {
        display: flex;
        animation: slideUp 0.3s ease-out;
    }
    @keyframes slideUp {
        from {
            transform: translateY(100%);
        }
        to {
            transform: translateY(0);
        }
    }
    .selection-count {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }
    .selection-count span {
        color: #d71514;
        font-weight: 700;
    }
    @media (max-width: 768px) {
        .selection-bar {
            flex-direction: column;
            gap: 1rem;
            padding: 1.25rem;
        }
        .selection-bar .btn {
            width: 100%;
        }
        .objets-grid {
            gap: 1.5rem;
        }
    }
    .btn-primary {
        font-weight: 500;
        letter-spacing: 0.3px;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }
    .btn-primary:hover::before {
        left: 100%;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(215, 21, 20, 0.4);
        background: linear-gradient(135deg, #b81211 0%, #d71514 100%);
    }
    /* Section Comment ça marche */
    .how-it-works {
        background: #f7fafc;
        padding: 2rem 0;
        margin-bottom: 1.5rem;
    }
    .how-it-works-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .how-it-works h2 {
        text-align: center;
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }
    .how-it-works p.subtitle {
        text-align: center;
        font-size: 0.9375rem;
        color: #718096;
        margin-bottom: 1.5rem;
    }
    .steps-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.25rem;
        margin-top: 1rem;
    }
    .step-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #f0f0f0;
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }
    .step-card:nth-child(1) { animation-delay: 0.1s; }
    .step-card:nth-child(2) { animation-delay: 0.2s; }
    .step-card:nth-child(3) { animation-delay: 0.3s; }
    .step-card:hover {
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 12px 32px rgba(215, 21, 20, 0.15);
        border-color: #d71514;
    }
    .step-number {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        font-weight: 700;
        margin: 0 auto 1rem;
        box-shadow: 0 4px 12px rgba(215, 21, 20, 0.3);
        transition: all 0.3s ease;
        animation: bounceIn 0.8s ease-out;
    }
    @keyframes bounceIn {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        50% {
            transform: scale(1.2);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    .step-card:hover .step-number {
        transform: scale(1.15) rotate(5deg);
        box-shadow: 0 6px 20px rgba(215, 21, 20, 0.4);
    }
    .step-card h3 {
        font-size: 1.0625rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }
    .step-card p {
        color: #718096;
        line-height: 1.5;
        font-size: 0.8125rem;
    }
    .step-icon {
        font-size: 2rem;
        color: #d71514;
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
        display: inline-block;
    }
    .step-card:hover .step-icon {
        transform: scale(1.2) rotate(5deg);
        color: #b81211;
    }
    /* Section Publicité */
    .ad-banner {
        background: #d71514;
        color: white;
        padding: 1.5rem 1.5rem;
        border-radius: 12px;
        margin: 1.5rem 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .ad-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.3; }
    }
    .ad-banner-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }
    .ad-banner h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.625rem;
    }
    .ad-banner p {
        font-size: 0.9375rem;
        opacity: 0.95;
        margin-bottom: 1rem;
        line-height: 1.5;
    }
    .ad-banner .btn {
        background: white;
        color: #d71514;
        font-weight: 600;
        padding: 0.625rem 1.5rem;
        border-radius: 8px;
        transition: all 0.3s;
        font-size: 0.875rem;
    }
    .ad-banner .btn:hover {
        background: #f7fafc;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
        @media (max-width: 768px) {
        .how-it-works {
            padding: 1.5rem 0;
        }
        .how-it-works h2 {
            font-size: 1.5rem;
        }
        .steps-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .ad-banner {
            padding: 1.25rem 1rem;
        }
        .ad-banner h3 {
            font-size: 1.25rem;
        }
        .ad-banner p {
            font-size: 0.875rem;
        }
    }
    /* Section Catégories Populaires */
    .categories-section {
        background: #f7fafc;
        padding: 2rem 0;
        margin-bottom: 1.5rem;
    }
    .categories-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .section-title {
        text-align: center;
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }
    .section-subtitle {
        text-align: center;
        font-size: 0.9375rem;
        color: #718096;
        margin-bottom: 1.5rem;
    }
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
    }
    .category-card {
        background: white;
        padding: 1.25rem 1rem;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border: 1px solid #f0f0f0;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .category-card {
        position: relative;
    }
    .category-card:hover {
        transform: translateY(-6px) scale(1.05);
        box-shadow: 0 12px 32px rgba(215, 21, 20, 0.2);
        border-color: #d71514;
        background: linear-gradient(135deg, #ffffff 0%, #fef2f2 100%);
    }
    .category-card-active {
        border-color: #d71514 !important;
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%) !important;
        box-shadow: 0 4px 16px rgba(215, 21, 20, 0.2) !important;
    }
    .category-card-active .category-icon {
        color: #b81211 !important;
    }
    .category-card-active .category-name {
        color: #d71514 !important;
        font-weight: 700 !important;
    }
    .category-card:hover .category-icon {
        transform: scale(1.2) rotate(5deg);
        color: #b81211;
    }
    .category-icon {
        font-size: 2rem;
        color: #d71514;
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
        display: inline-block;
    }
    .category-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.375rem;
    }
    .category-count {
        font-size: 0.75rem;
        color: #718096;
    }
    /* Section Objets Populaires */
    .popular-section {
        background: white;
        padding: 2rem 0;
        margin-bottom: 1.5rem;
    }
    .popular-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .objets-carousel {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.25rem;
        margin-top: 1rem;
    }
    /* Section Témoignages */
    .testimonials-section {
        background: #f7fafc;
        padding: 2rem 0;
        margin-bottom: 1.5rem;
    }
    .testimonials-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.25rem;
        margin-top: 1rem;
    }
    .testimonial-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #f0f0f0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }
    .testimonial-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 12px 32px rgba(215, 21, 20, 0.15);
        border-color: #d71514;
    }
    .testimonial-stars {
        color: #f59e0b;
        font-size: 1rem;
        margin-bottom: 0.75rem;
    }
    .testimonial-text {
        color: #4a5568;
        line-height: 1.6;
        margin-bottom: 1rem;
        font-style: italic;
        font-size: 0.875rem;
    }
    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .testimonial-author-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #d71514;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
    }
    .testimonial-author-info h4 {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.125rem;
    }
    .testimonial-author-info p {
        font-size: 0.75rem;
        color: #718096;
    }
    /* Section Pourquoi nous choisir */
    .why-choose-section {
        background: white;
        padding: 2rem 0;
        margin-bottom: 1.5rem;
    }
    .why-choose-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.25rem;
        margin-top: 1rem;
    }
    .feature-card {
        text-align: center;
        padding: 1.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }
    .feature-card:nth-child(1) { animation-delay: 0.1s; }
    .feature-card:nth-child(2) { animation-delay: 0.2s; }
    .feature-card:nth-child(3) { animation-delay: 0.3s; }
    .feature-card:nth-child(4) { animation-delay: 0.4s; }
    .feature-card:hover {
        transform: translateY(-6px);
    }
    .feature-icon {
        font-size: 2.25rem;
        background: linear-gradient(135deg, #d71514 0%, #b81211 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
        display: inline-block;
    }
    .feature-card:hover .feature-icon {
        transform: scale(1.2) rotate(5deg);
    }
    .feature-title {
        font-size: 1.0625rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }
    .feature-description {
        color: #718096;
        line-height: 1.5;
        font-size: 0.8125rem;
    }
    /* Breadcrumbs */
    .breadcrumbs {
        background: white;
        padding: 0.75rem 0;
        margin-bottom: 1rem;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.875rem;
    }
    .breadcrumbs-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .breadcrumbs a {
        color: #718096;
        text-decoration: none;
        transition: color 0.2s;
    }
    .breadcrumbs a:hover {
        color: #d71514;
    }
    .breadcrumbs span {
        color: #cbd5e0;
        margin: 0 0.5rem;
    }
    /* Badge Disponibilité */
    .availability-badge {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.6875rem;
        font-weight: 600;
        z-index: 5;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        animation: slideInRight 0.5s ease-out;
        transition: all 0.3s ease;
    }
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .objet-card:hover .availability-badge {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }
    /* Section Newsletter */
    .newsletter-section {
        background: #d71514;
        color: white;
        padding: 2rem 0;
        margin-bottom: 1.5rem;
    }
    .newsletter-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 1.5rem;
        text-align: center;
    }
    .newsletter-content h2 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }
    .newsletter-content p {
        font-size: 0.9375rem;
    }
    .newsletter-form {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.25rem;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
    .newsletter-input {
        flex: 1;
        padding: 0.625rem 1rem;
        border: none;
        border-radius: 8px;
        font-size: 0.875rem;
    }
    .newsletter-input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
    }
    .newsletter-btn {
        background: white;
        color: #d71514;
        border: none;
        padding: 0.625rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 0.875rem;
    }
    .newsletter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    /* Section FAQ */
    .faq-section {
        background: #f7fafc;
        padding: 2rem 0;
        margin-bottom: 1.5rem;
    }
    .faq-content {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .faq-item {
        background: white;
        margin-bottom: 0.75rem;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .faq-question {
        padding: 1rem 1.25rem;
        font-weight: 600;
        color: #1a202c;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background 0.2s;
        font-size: 0.9375rem;
    }
    .faq-question:hover {
        background: #f7fafc;
    }
    .faq-answer {
        padding: 0 1.25rem 1rem;
        color: #718096;
        line-height: 1.6;
        display: none;
        font-size: 0.8125rem;
    }
    .faq-item.active .faq-answer {
        display: block;
    }
    .faq-icon {
        transition: transform 0.3s;
    }
    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }
    /* Call-to-action flottant */
    .floating-cta {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: #d71514;
        color: white;
        padding: 1rem 2rem;
        border-radius: 50px;
        box-shadow: 0 4px 20px rgba(215, 21, 20, 0.4);
        z-index: 999;
        display: none;
        align-items: center;
        gap: 0.75rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    .floating-cta:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 24px rgba(215, 21, 20, 0.5);
        color: white;
    }
    .floating-cta.show {
        display: flex;
    }
    @media (max-width: 768px) {
        .categories-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .testimonials-grid {
            grid-template-columns: 1fr;
        }
        .features-grid {
            grid-template-columns: 1fr;
        }
        .newsletter-form {
            flex-direction: column;
        }
        .floating-cta {
            bottom: 1rem;
            right: 1rem;
            padding: 0.875rem 1.5rem;
            font-size: 0.875rem;
        }
    }
</style>
@endpush

@section('content')
<div class="hero">
    <div class="hero-wrapper">
        <div class="hero-content">
            <h1>Louez ce dont vous avez besoin</h1>
            <p>Découvrez notre catalogue d'objets disponibles à la location</p>
            @if(!Auth::guard('web')->check() && !Auth::guard('admin')->check())
            <div style="margin-top: 1.25rem;">
                <a href="{{ route('public.auth.register') }}" class="btn" style="background: white; color: #d71514; padding: 0.75rem 1.5rem; font-weight: 600; margin-right: 0.75rem; font-size: 0.875rem; border-radius: 8px; transition: all 0.3s;">
                    Créer un compte
                </a>
                <a href="{{ route('public.auth.login') }}" class="btn" style="background: transparent; border: 2px solid white; color: white; padding: 0.75rem 1.5rem; font-weight: 600; font-size: 0.875rem; border-radius: 8px; transition: all 0.3s;">
                    Se connecter
                </a>
            </div>
            @endif
        </div>

        <!-- Formulaire de recherche superposé sur l'image -->
        <div class="hero-search-container">
            <div class="filters">
        <form method="GET" action="{{ route('public.objets.index') }}" id="searchForm">
            @if(request('sous_categorie_id'))
                <input type="hidden" name="sous_categorie_id" value="{{ request('sous_categorie_id') }}">
            @endif
            @if(request('type_location_id'))
                <input type="hidden" name="type_location_id" value="{{ request('type_location_id') }}">
            @endif
            <div class="filters-row">
                <div class="form-group">
                    <label class="form-label">Rechercher</label>
                    <input type="text"
                           name="search"
                           id="searchInput"
                           class="form-control"
                           placeholder="Nom de l'objet..."
                           value="{{ request('search') }}"
                           autocomplete="off">
                </div>
                <div class="form-group">
                    <label class="form-label">Catégorie</label>
                    <select name="categorie_id" id="categorieSelect" class="form-control">
                        <option value="">Toutes</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }} ({{ $categorie->objets_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Sous-catégorie</label>
                    <select name="sous_categorie_id" id="sousCategorieSelect" class="form-control">
                        <option value="">Toutes</option>
                        @if(request('categorie_id'))
                            @php
                                $sousCategories = \App\Models\SousCategorie::where('categorie_id', request('categorie_id'))->orderBy('nom')->get();
                            @endphp
                            @foreach($sousCategories as $sousCategorie)
                                <option value="{{ $sousCategorie->id }}" {{ request('sous_categorie_id') == $sousCategorie->id ? 'selected' : '' }}>
                                    {{ $sousCategorie->nom }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Type de location</label>
                    <select name="type_location_id" id="typeLocationSelect" class="form-control">
                        <option value="">Tous</option>
                        @foreach($typesLocation as $typeLocation)
                            <option value="{{ $typeLocation->id }}" {{ request('type_location_id') == $typeLocation->id ? 'selected' : '' }}>
                                {{ $typeLocation->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Prix max (XOF)</label>
                    <input type="number"
                           name="prix_max"
                           id="prixMaxInput"
                           class="form-control"
                           placeholder="Prix maximum"
                           value="{{ request('prix_max') }}"
                           step="1">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;" id="searchButton">
                        <i class="fas fa-search"></i> <span id="searchButtonText">Rechercher</span>
                    </button>
                </div>
            </div>
            <!-- Recherche par image -->
            <div class="filters-row" style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Rechercher par image</label>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input type="file"
                               id="searchImageInput"
                               name="search_image"
                               accept="image/jpeg,image/jpg,image/png,image/webp"
                               style="flex: 1; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 8px; font-size: 0.875rem;"
                               onchange="handleImageUpload(event)">
                        <button type="button"
                                class="btn btn-secondary"
                                onclick="clearImagePreview()"
                                id="clearImageBtn"
                                style="display: none; white-space: nowrap;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="imagePreview" style="margin-top: 0.5rem; display: none;">
                        <img id="previewImg" src="" alt="Aperçu" style="max-width: 200px; max-height: 150px; border-radius: 8px; border: 1px solid #cbd5e0;">
                    </div>
                    <div id="searchLabels" style="margin-top: 0.5rem; font-size: 0.875rem; color: #4a5568;">
                        @if(isset($searchLabelsPrincipaux) && !empty($searchLabelsPrincipaux))
                            <div style="margin-bottom: 0.25rem;">
                                <strong style="color: #d71514;">Éléments principaux :</strong>
                                <span style="color: #2d3748;">{{ implode(', ', $searchLabelsPrincipaux) }}</span>
                            </div>
                        @endif
                        @if(isset($searchLabelsSecondaires) && !empty($searchLabelsSecondaires))
                            <div>
                                <strong style="color: #718096;">Caractéristiques :</strong>
                                <span style="color: #718096;">{{ implode(', ', $searchLabelsSecondaires) }}</span>
                            </div>
                        @endif
                        @if(isset($searchLabels) && !empty($searchLabels) && (!isset($searchLabelsPrincipaux) || empty($searchLabelsPrincipaux)))
                            <strong>Éléments détectés :</strong> {{ implode(', ', $searchLabels) }}
                        @endif
                    </div>
                </div>
                <div class="form-group" style="display: flex; align-items: end;">
                    <button type="button"
                            class="btn btn-primary"
                            onclick="performImageSearch()"
                            id="searchImageButton"
                            style="width: 100%; white-space: nowrap;">
                        <i class="fas fa-camera"></i> Rechercher par image
                    </button>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'categorie_id', 'sous_categorie_id', 'type_location_id', 'prix_max']))
                <div style="margin-top: 1rem; text-align: center;">
                    <a href="{{ route('public.objets.index') }}" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.5rem 1rem;" id="resetFiltersBtn">
                        <i class="fas fa-times"></i> Réinitialiser tous les filtres
                    </a>
                </div>
            @endif
        </form>
        </div>
        </div>
    </div>
</div>



<!-- Section Comment ça marche -->
<div class="how-it-works">
    <div class="how-it-works-content">
        <h2>Comment ça marche ?</h2>
        <p class="subtitle">Trois étapes simples pour louer l'objet dont vous avez besoin</p>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Recherchez</h3>
                <p>Parcourez notre catalogue et trouvez l'objet qui correspond à vos besoins</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>Réservez</h3>
                <p>Choisissez vos dates de location et confirmez votre réservation en quelques clics</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Récupérez</h3>
                <p>Récupérez votre objet et profitez-en pendant toute la durée de votre location</p>
            </div>
        </div>
    </div>
</div>

<!-- Section Catégories Populaires -->
@if(isset($categoriesPopulaires) && $categoriesPopulaires->count() > 0)
<div class="categories-section">
    <div class="categories-content">
        <h2 class="section-title">Catégories populaires</h2>
        <p class="section-subtitle">Explorez nos catégories les plus demandées</p>
        <div class="categories-grid">
            @foreach($categoriesPopulaires as $categorie)
            <a href="{{ route('public.categories.show', $categorie) }}" class="category-card">
                <div class="category-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <div class="category-name">{{ $categorie->nom }}</div>
                <div class="category-count">{{ $categorie->objets_count }} objet(s)</div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Section Objets Populaires -->
@if(isset($objetsPopulaires) && $objetsPopulaires->count() > 0)
<div class="popular-section">
    <div class="popular-content">
        <h2 class="section-title">Objets populaires</h2>
        <p class="section-subtitle">Les objets les plus réservés par notre communauté</p>
        <div class="objets-carousel">
            @foreach($objetsPopulaires as $objet)
            <div class="objet-card">
                @php
                    // Déterminer quelle image utiliser
                    $imageToUse = $objet->image;
                    if (!$imageToUse && $objet->type === 'service' && $objet->categorie && $objet->categorie->image) {
                        $imageToUse = $objet->categorie->image;
                    }
                @endphp
                @if($imageToUse)
                    <div style="position: relative; display: block;">
                        <img src="/{{$imageToUse}}" alt="{{ $objet->nom }}" class="objet-image">
                        @if($objet->nombre_avis > 0)
                            <div class="objet-rating-badge">
                                <span class="rating-star">★</span>
                                <span class="rating-score">{{ number_format($objet->note_moyenne, 1) }}/5</span>
                                <span class="rating-count">({{ $objet->nombre_avis }})</span>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="objet-image" style="display: flex; align-items: center; justify-content: center; color: #cbd5e0; position: relative;">
                        <i class="fas fa-image fa-3x"></i>
                        @if($objet->nombre_avis > 0)
                            <div class="objet-rating-badge">
                                <span class="rating-star">★</span>
                                <span class="rating-score">{{ number_format($objet->note_moyenne, 1) }}/5</span>
                                <span class="rating-count">({{ $objet->nombre_avis }})</span>
                            </div>
                        @endif
                    </div>
                @endif
                <div class="objet-card-body">
                    <div class="objet-categorie">{{ $objet->categorie ? $objet->categorie->nom : 'Sans catégorie' }}</div>
                    <h3 class="objet-nom">{{ $objet->nom }}</h3>
                    <div class="objet-prix">
                        {{ number_format($objet->prix_location, 0) }} <span class="objet-prix-label">XOF/jour</span>
                    </div>
                    <a href="{{ route('public.objets.show', $objet) }}" class="btn btn-primary" style="width: 100%;">
                        Voir les détails
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Section Pourquoi nous choisir -->
<div class="why-choose-section">
    <div class="why-choose-content">
        <h2 class="section-title">Pourquoi nous choisir ?</h2>
        <p class="section-subtitle">Une plateforme de confiance pour tous vos besoins de location</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Sécurisé et fiable</h3>
                <p class="feature-description">Tous nos loueurs sont vérifiés et nos transactions sont sécurisées</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="feature-title">Réservation rapide</h3>
                <p class="feature-description">Réservez en quelques clics et recevez une confirmation immédiate</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="feature-title">Support client</h3>
                <p class="feature-description">Notre équipe est disponible pour vous accompagner à tout moment</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="feature-title">Avis vérifiés</h3>
                <p class="feature-description">Consultez les avis authentiques de nos utilisateurs</p>
            </div>
        </div>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Breadcrumbs -->
    {{-- <div class="breadcrumbs">
        <div class="breadcrumbs-content">
            <a href="{{ route('public.objets.index') }}">Accueil</a>
            @if(isset($categorieSelectionnee) && $categorieSelectionnee)
                <span>/</span>
                <span style="color: #d71514; font-weight: 600;">{{ $categorieSelectionnee->nom }}</span>
            @elseif(request()->anyFilled(['search', 'prix_max', 'sort']))
                <span>/</span>
                <span style="color: #2d3748;">Recherche</span>
            @endif
        </div>
    </div> --}}

    <!-- Message de filtre par catégorie -->
    @if(isset($categorieSelectionnee) && $categorieSelectionnee)
    <div style="background: linear-gradient(135deg, rgba(215, 21, 20, 0.1) 0%, rgba(184, 18, 17, 0.05) 100%); padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 1.5rem; border-left: 4px solid #d71514; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; animation: fadeInUp 0.4s ease-out;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <i class="fas fa-filter" style="color: #d71514; font-size: 1.25rem;"></i>
            <div>
                <strong style="color: #1a202c;">Filtre actif :</strong>
                <span style="color: #4a5568; margin-left: 0.5rem;">{{ $categorieSelectionnee->nom }}</span>
                <span style="color: #718096; font-size: 0.875rem; margin-left: 0.5rem;">({{ $objets->total() }} objet(s) trouvé(s))</span>
            </div>
        </div>
        <a href="{{ route('public.objets.index') }}" style="color: #d71514; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; transition: all 0.3s;">
            <i class="fas fa-times"></i> Retirer le filtre
        </a>
    </div>
    @endif

    <!-- Bannière publicitaire -->
    <div class="ad-banner">
        <div class="ad-banner-content">
            <h3>Devenez loueur et gagnez de l'argent</h3>
            <p>Vous avez des objets inutilisés ? Mettez-les en location et générez des revenus supplémentaires. Rejoignez notre communauté de loueurs dès aujourd'hui !</p>
            <a href="{{ route('admin.register') }}" class="btn">Devenir loueur</a>
        </div>
    </div>

    <form id="selectionForm" method="GET" action="{{ route('public.objets.reservation.multiple') }}">
        <!-- Champ caché pour stocker tous les IDs sélectionnés (y compris ceux des autres pages) -->
        <div id="hiddenSelectedIds"></div>
        <div id="objets-list" class="objets-grid">
            @include('public.objets.partials.objets-list', ['objets' => $objets])
        </div>
    </form>

    <div class="selection-bar" id="selectionBar">
        <div class="selection-count">
            <span id="selectionCount">0</span> objet(s) sélectionné(s)
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <button type="button" class="btn btn-secondary" onclick="clearAllSelections();" style="white-space: nowrap;">
                <i class="fas fa-times"></i> Tout effacer
            </button>
            <button type="button" class="btn btn-primary" onclick="document.getElementById('selectionForm').submit();">
                <i class="fas fa-calendar-check"></i> Réserver la sélection
            </button>
        </div>
    </div>

    <div id="pagination-container">
        @include('public.objets.partials.pagination', ['objets' => $objets])
    </div>
</div>

<!-- Section Témoignages -->
@if(isset($temoignages) && $temoignages->count() > 0)
<div class="testimonials-section">
    <div class="testimonials-content">
        <h2 class="section-title">Ce que disent nos utilisateurs</h2>
        <p class="section-subtitle">Découvrez les expériences de nos clients satisfaits</p>
        <div class="testimonials-grid">
            @foreach($temoignages as $temoignage)
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    @for($i = 0; $i < $temoignage->note; $i++)
                        ★
                    @endfor
                </div>
                <p class="testimonial-text">"{{ \Illuminate\Support\Str::limit($temoignage->commentaire, 150) }}"</p>
                <div class="testimonial-author">
                    <div class="testimonial-author-avatar">
                        {{ strtoupper(substr($temoignage->user->prenoms ?? 'U', 0, 1)) }}{{ strtoupper(substr($temoignage->user->nom ?? 'S', 0, 1)) }}
                    </div>
                    <div class="testimonial-author-info">
                        <h4>{{ $temoignage->user->prenoms ?? 'Utilisateur' }} {{ $temoignage->user->nom ?? '' }}</h4>
                        <p>{{ $temoignage->objet->nom }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Section Newsletter -->
@if(!Auth::guard('web')->check() && !Auth::guard('admin')->check())
<div class="newsletter-section">
    <div class="newsletter-content">
        <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">Restez informé</h2>
        <p style="font-size: 1.125rem; opacity: 0.95;">Recevez nos dernières offres et nouveautés directement dans votre boîte mail</p>
        <form class="newsletter-form" method="POST" action="#">
            @csrf
            <input type="email" name="email" class="newsletter-input" placeholder="Votre adresse email" required>
            <button type="submit" class="newsletter-btn">S'abonner</button>
        </form>
    </div>
</div>
@endif

<!-- Section FAQ -->
<div class="faq-section">
    <div class="faq-content">
        <h2 class="section-title">Questions fréquentes</h2>
        <p class="section-subtitle">Trouvez rapidement les réponses à vos questions</p>
        <div class="faq-list">
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Comment puis-je réserver un objet ?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Pour réserver un objet, parcourez notre catalogue, sélectionnez l'objet qui vous intéresse, choisissez vos dates de location et remplissez le formulaire de réservation. Vous recevrez une confirmation par email une fois votre demande approuvée par le propriétaire.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Quels sont les modes de paiement acceptés ?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Nous acceptons plusieurs modes de paiement sécurisés. Les détails de paiement seront communiqués lors de la confirmation de votre réservation. Le paiement s'effectue généralement au moment de la récupération de l'objet.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Que faire en cas de problème avec l'objet loué ?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>En cas de problème, vous pouvez créer un litige directement depuis votre espace utilisateur. Notre équipe examinera votre demande et vous accompagnera dans la résolution du problème. Vous pouvez également contacter directement le propriétaire via la plateforme.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Puis-je annuler ma réservation ?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Oui, vous pouvez annuler votre réservation depuis votre espace utilisateur. Les conditions d'annulation et d'éventuels frais dépendent de la politique du propriétaire et du délai avant la date de début de location.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFaq(this)">
                    <span>Comment devenir loueur sur la plateforme ?</span>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>Pour devenir loueur, cliquez sur le bouton "Devenir loueur" en haut de la page ou accédez directement à la page d'inscription propriétaire. Remplissez le formulaire d'inscription et commencez à mettre vos objets en location dès validation de votre compte.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call-to-action flottant -->
@if(!Auth::guard('web')->check() && !Auth::guard('admin')->check())
<a href="{{ route('public.auth.register') }}" class="floating-cta" id="floatingCta">
    <i class="fas fa-user-plus"></i>
    <span>Créer un compte</span>
</a>
@endif

@push('scripts')
<script>
    // Recherche AJAX
    let searchTimeout;
    let isSearching = false;

    function performSearch() {
        if (isSearching) return;

        isSearching = true;
        const searchForm = document.getElementById('searchForm');

        // Collecter tous les paramètres du formulaire de recherche
        const formData = new FormData();

        // Paramètres du formulaire de recherche principal
        if (searchForm) {
            const searchFormData = new FormData(searchForm);
            for (let [key, value] of searchFormData.entries()) {
                if (value) formData.append(key, value);
            }
        }

        const searchButton = document.getElementById('searchButton');
        const searchButtonText = document.getElementById('searchButtonText');
        const objetsList = document.getElementById('objets-list');
        const paginationContainer = document.getElementById('pagination-container');

        // Afficher l'état de chargement
        if (searchButton && searchButtonText) {
            searchButton.disabled = true;
            searchButtonText.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recherche...';
        }

        // Créer l'URL avec les paramètres
        const params = new URLSearchParams(formData);
        const url = '{{ route("public.objets.index") }}?' + params.toString();

        // Faire la requête AJAX
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            // Mettre à jour la liste des objets
            objetsList.innerHTML = data.html;

            // Mettre à jour la pagination
            paginationContainer.innerHTML = data.pagination;

            // Restaurer les sélections
            restoreSelection();
            updateHiddenFields();

            // Réinitialiser les event listeners pour les nouvelles cartes
            initializeCardListeners();

            // Scroll vers la liste des objets
            setTimeout(() => {
                const offsetTop = objetsList.offsetTop - 100;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }, 100);

            // Mettre à jour l'URL sans recharger la page
            window.history.pushState({}, '', url);
        })
        .catch(error => {
            console.error('Erreur lors de la recherche:', error);
            // En cas d'erreur, recharger la page normalement
            form.submit();
        })
        .finally(() => {
            isSearching = false;
            if (searchButton && searchButtonText) {
                searchButton.disabled = false;
                searchButtonText.innerHTML = '<i class="fas fa-search"></i> Filtrer';
            }
        });
    }

    function initializeCardListeners() {
        // Empêcher la propagation du clic sur la checkbox
        document.querySelectorAll('.objet-checkbox').forEach(checkbox => {
            checkbox.removeEventListener('click', handleCheckboxClick);
            checkbox.addEventListener('click', handleCheckboxClick);
        });

        // Gérer le clic sur la carte
        document.querySelectorAll('.objet-card').forEach(card => {
            card.removeEventListener('click', handleCardClick);
            card.addEventListener('click', handleCardClick);
        });
    }

    function handleCheckboxClick(e) {
        e.stopPropagation();
        updateSelection();
    }

    function handleCardClick(e) {
        // Ne pas déclencher si on clique sur la checkbox ou le bouton
        if (e.target.closest('.objet-checkbox') || e.target.closest('a')) {
            return;
        }
        const checkbox = this.querySelector('.objet-checkbox');
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            updateSelection();
        }
    }

    // Fonction pour basculer les questions FAQ
    function toggleFaq(element) {
        const faqItem = element.closest('.faq-item');
        const isActive = faqItem.classList.contains('active');

        // Fermer toutes les autres FAQ
        document.querySelectorAll('.faq-item').forEach(item => {
            item.classList.remove('active');
        });

        // Ouvrir celle-ci si elle n'était pas active
        if (!isActive) {
            faqItem.classList.add('active');
        }
    }

    // Afficher le CTA flottant après scroll
    window.addEventListener('scroll', function() {
        const floatingCta = document.getElementById('floatingCta');
        if (floatingCta) {
            if (window.scrollY > 500) {
                floatingCta.classList.add('show');
            } else {
                floatingCta.classList.remove('show');
            }
        }
    });

    const STORAGE_KEY = 'selected_objets_ids';

    // Fonction pour sauvegarder les sélections dans localStorage
    function saveSelection() {
        // Récupérer les IDs déjà sauvegardés
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');

        // Mettre à jour avec les checkboxes de la page actuelle
        document.querySelectorAll('.objet-checkbox').forEach(checkbox => {
            const id = checkbox.value;
            const index = savedIds.indexOf(id);

            if (checkbox.checked && index === -1) {
                // Ajouter l'ID s'il est coché et n'est pas déjà dans la liste
                savedIds.push(id);
            } else if (!checkbox.checked && index !== -1) {
                // Retirer l'ID s'il n'est pas coché mais est dans la liste
                savedIds.splice(index, 1);
            }
        });

        // Sauvegarder la liste mise à jour
        localStorage.setItem(STORAGE_KEY, JSON.stringify(savedIds));
        updateHiddenFields();
    }

    // Fonction pour mettre à jour les champs cachés avec tous les IDs sélectionnés
    function updateHiddenFields() {
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        const hiddenContainer = document.getElementById('hiddenSelectedIds');
        if (hiddenContainer) {
            // Supprimer les anciens champs
            hiddenContainer.innerHTML = '';
            // Ajouter un champ hidden pour chaque ID sélectionné
            savedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'objets[]';
                input.value = id;
                hiddenContainer.appendChild(input);
            });
        }
    }

    // Fonction pour restaurer les sélections depuis localStorage
    function restoreSelection() {
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        savedIds.forEach(id => {
            const checkbox = document.querySelector(`.objet-checkbox[value="${id}"]`);
            if (checkbox) {
                checkbox.checked = true;
                checkbox.closest('.objet-card').classList.add('selected');
            }
        });
        updateSelection();
    }

    function updateSelection() {
        // Sauvegarder les sélections
        saveSelection();

        // Récupérer le nombre total d'objets sélectionnés (depuis localStorage)
        const savedIds = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        const totalCount = savedIds.length;

        const selectionBar = document.getElementById('selectionBar');
        const selectionCount = document.getElementById('selectionCount');

        selectionCount.textContent = totalCount;

        // Mettre à jour l'affichage visuel des cartes sur la page actuelle
        const checkboxes = document.querySelectorAll('.objet-checkbox');
        checkboxes.forEach(checkbox => {
            const card = checkbox.closest('.objet-card');
            if (checkbox.checked) {
                card.classList.add('selected');
            } else {
                card.classList.remove('selected');
            }
        });

        if (totalCount > 0) {
            selectionBar.classList.add('active');
        } else {
            selectionBar.classList.remove('active');
        }
    }

    // Gérer le formulaire de recherche
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('searchInput');
        const categorieSelect = document.getElementById('categorieSelect');
        const prixMaxInput = document.getElementById('prixMaxInput');
        const resetFiltersBtn = document.getElementById('resetFiltersBtn');

        // Intercepter le submit du formulaire
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                clearTimeout(searchTimeout);
                performSearch();
            });
        }

        // Recherche en temps réel avec debounce (optionnel)
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if (this.value.length >= 2 || this.value.length === 0) {
                        performSearch();
                    }
                }, 500);
            });
        }

        // Recherche lors du changement de catégorie
        if (categorieSelect) {
            categorieSelect.addEventListener('change', function() {
                loadSousCategories(this.value);
                performSearch();
            });
        }

        // Charger les sous-catégories si une catégorie est déjà sélectionnée
        const categorieId = categorieSelect ? categorieSelect.value : null;
        if (categorieId) {
            loadSousCategories(categorieId);
        }

        // Recherche lors du changement de sous-catégorie
        const sousCategorieSelect = document.getElementById('sousCategorieSelect');
        if (sousCategorieSelect) {
            sousCategorieSelect.addEventListener('change', function() {
                performSearch();
            });
        }

        // Recherche lors du changement de type de location
        const typeLocationSelect = document.getElementById('typeLocationSelect');
        if (typeLocationSelect) {
            typeLocationSelect.addEventListener('change', function() {
                performSearch();
            });
        }

        // Recherche lors du changement de prix max (avec debounce)
        if (prixMaxInput) {
            prixMaxInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    performSearch();
                }, 800);
            });
        }

        // Gérer le bouton de réinitialisation
        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.location.href = '{{ route("public.objets.index") }}';
            });
        }

        // Initialiser les listeners des cartes
        initializeCardListeners();

        restoreSelection();
        updateHiddenFields();

        // Si on vient d'une pagination ou d'un clic sur catégorie, scroller vers la liste des objets
        if (sessionStorage.getItem('scroll_to_objets_list') === 'true' || sessionStorage.getItem('scrollToObjets') === 'true') {
            sessionStorage.removeItem('scroll_to_objets_list');
            sessionStorage.removeItem('scrollToObjets');
            setTimeout(() => {
                const objetsList = document.getElementById('objets-list');
                if (objetsList) {
                    const offsetTop = objetsList.offsetTop - 100; // 100px de marge en haut
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            }, 100);
        }
    });

    // Intercepter les clics sur les liens de pagination pour AJAX
    document.addEventListener('click', function(e) {
        const paginationLink = e.target.closest('.pagination .page-link');
        if (paginationLink && paginationLink.href && !paginationLink.classList.contains('disabled')) {
            e.preventDefault();

            // Récupérer l'URL de la pagination
            const url = paginationLink.href;

            // Faire la requête AJAX
            isSearching = true;
            const objetsList = document.getElementById('objets-list');
            const paginationContainer = document.getElementById('pagination-container');

            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                objetsList.innerHTML = data.html;
                paginationContainer.innerHTML = data.pagination;
                restoreSelection();
                updateHiddenFields();
                initializeCardListeners();

                // Scroll vers la liste
                setTimeout(() => {
                    const offsetTop = objetsList.offsetTop - 100;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }, 100);

                window.history.pushState({}, '', url);
            })
            .catch(error => {
                console.error('Erreur lors de la pagination:', error);
                window.location.href = url;
            })
            .finally(() => {
                isSearching = false;
            });
        }
    });

    // Les listeners sont maintenant gérés par initializeCardListeners()

    // Fonction pour effacer toutes les sélections
    function clearAllSelections() {
        if (confirm('Êtes-vous sûr de vouloir effacer toutes les sélections ?')) {
            localStorage.removeItem(STORAGE_KEY);
            // Décocher toutes les checkboxes de la page actuelle
            document.querySelectorAll('.objet-checkbox').forEach(checkbox => {
                checkbox.checked = false;
                checkbox.closest('.objet-card').classList.remove('selected');
            });
            updateSelection();
        }
    }

    // Nettoyer les sélections après soumission du formulaire
    document.getElementById('selectionForm')?.addEventListener('submit', function(e) {
        // S'assurer que tous les IDs sélectionnés sont inclus dans le formulaire
        updateHiddenFields();
        // Nettoyer localStorage après soumission
        setTimeout(() => {
            localStorage.removeItem(STORAGE_KEY);
        }, 100);
    });

    // Fonctions pour la recherche par image
    function handleImageUpload(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
                const clearBtn = document.getElementById('clearImageBtn');

                previewImg.src = e.target.result;
                preview.style.display = 'block';
                clearBtn.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    function clearImagePreview() {
        const input = document.getElementById('searchImageInput');
        const preview = document.getElementById('imagePreview');
        const clearBtn = document.getElementById('clearImageBtn');
        const labelsDiv = document.getElementById('searchLabels');

        input.value = '';
        preview.style.display = 'none';
        clearBtn.style.display = 'none';
        labelsDiv.innerHTML = '';
    }

    function performImageSearch() {
        const input = document.getElementById('searchImageInput');
        const file = input.files[0];

        if (!file) {
            alert('Veuillez sélectionner une image');
            return;
        }

        // Vérifier la taille du fichier (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            alert('L\'image est trop grande. Taille maximum: 5MB');
            return;
        }

        // Créer un FormData
        const formData = new FormData();
        formData.append('search_image', file);

        // Ajouter les filtres existants
        const searchInput = document.getElementById('searchInput');
        const categorieSelect = document.getElementById('categorieSelect');
        const sousCategorieSelect = document.getElementById('sousCategorieSelect');
        const typeLocationSelect = document.getElementById('typeLocationSelect');
        const prixMaxInput = document.getElementById('prixMaxInput');
        const sortSelect = document.getElementById('sort');

        if (searchInput && searchInput.value) {
            formData.append('search', searchInput.value);
        }
        if (categorieSelect && categorieSelect.value) {
            formData.append('categorie_id', categorieSelect.value);
        }
        if (sousCategorieSelect && sousCategorieSelect.value) {
            formData.append('sous_categorie_id', sousCategorieSelect.value);
        }
        if (typeLocationSelect && typeLocationSelect.value) {
            formData.append('type_location_id', typeLocationSelect.value);
        }
        if (prixMaxInput && prixMaxInput.value) {
            formData.append('prix_max', prixMaxInput.value);
        }
        if (sortSelect && sortSelect.value) {
            formData.append('sort', sortSelect.value);
        }

        // Afficher un indicateur de chargement
        const searchButton = document.getElementById('searchImageButton');
        const originalText = searchButton.innerHTML;
        searchButton.disabled = true;
        searchButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyse en cours...';

        // Faire la requête AJAX
        fetch('{{ route("public.objets.searchByImage") }}', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Erreur lors de la recherche');
                });
            }
            return response.json();
        })
        .then(data => {
            // Mettre à jour la liste des objets
            const objetsList = document.getElementById('objets-list');
            const paginationContainer = document.getElementById('pagination-container');

            if (objetsList) {
                objetsList.innerHTML = data.html;
            }
            if (paginationContainer && data.pagination) {
                paginationContainer.innerHTML = data.pagination;
            }

            // Afficher les labels détectés
            const labelsDiv = document.getElementById('searchLabels');
            let labelsHtml = '';

            if (data.searchLabelsPrincipaux && data.searchLabelsPrincipaux.length > 0) {
                labelsHtml += '<div style="margin-bottom: 0.25rem;"><strong style="color: #d71514;">Éléments principaux :</strong> <span style="color: #2d3748;">' + data.searchLabelsPrincipaux.join(', ') + '</span></div>';
            }

            if (data.searchLabels && data.searchLabels.length > 0) {
                const secondaires = data.searchLabels.filter(label =>
                    !data.searchLabelsPrincipaux || !data.searchLabelsPrincipaux.includes(label)
                );
                if (secondaires.length > 0) {
                    labelsHtml += '<div><strong style="color: #718096;">Caractéristiques :</strong> <span style="color: #718096;">' + secondaires.join(', ') + '</span></div>';
                }
            }

            if (labelsHtml) {
                labelsDiv.innerHTML = labelsHtml;
                labelsDiv.style.display = 'block';
            }

            // Scroll vers la liste
            setTimeout(() => {
                const offsetTop = objetsList ? objetsList.offsetTop - 100 : 0;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }, 100);

            // Réinitialiser le bouton
            searchButton.disabled = false;
            searchButton.innerHTML = originalText;
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la recherche par image: ' + error.message);

            // Réinitialiser le bouton
            searchButton.disabled = false;
            searchButton.innerHTML = originalText;
        });
    }

    // Fonction pour charger les sous-catégories d'une catégorie
    function loadSousCategories(categorieId) {
        const sousCategorieSelect = document.getElementById('sousCategorieSelect');
        if (!sousCategorieSelect) return;

        if (!categorieId) {
            sousCategorieSelect.innerHTML = '<option value="">Toutes</option>';
            sousCategorieSelect.disabled = false;
            return;
        }

        sousCategorieSelect.innerHTML = '<option value="">Chargement...</option>';
        sousCategorieSelect.disabled = true;

        const oldSousCategorieId = @json(request('sous_categorie_id'));

        fetch(`{{ route('public.objets.sous-categories', ':categorieId') }}`.replace(':categorieId', categorieId))
            .then(response => response.json())
            .then(sousCategories => {
                sousCategorieSelect.innerHTML = '<option value="">Toutes</option>';

                sousCategories.forEach(sousCategorie => {
                    const option = document.createElement('option');
                    option.value = sousCategorie.id;
                    option.textContent = sousCategorie.nom;
                    // Sélectionner si c'était l'ancienne valeur
                    if (oldSousCategorieId && sousCategorie.id == oldSousCategorieId) {
                        option.selected = true;
                    }
                    sousCategorieSelect.appendChild(option);
                });

                sousCategorieSelect.disabled = false;
            })
            .catch(error => {
                console.error('Erreur lors du chargement des sous-catégories:', error);
                sousCategorieSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                sousCategorieSelect.disabled = false;
            });
    }
</script>
@endpush
@endsection

