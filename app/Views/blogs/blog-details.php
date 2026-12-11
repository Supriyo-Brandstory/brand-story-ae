<style>
    :root {
        --premium-purple: #6344d4;
        --premium-purple-dark: #1a0b38;
        --premium-purple-light: #f3f0ff;
        --premium-yellow: #ffc107;
        --premium-gray: #f8f9fa;
        --premium-text: #212529;
        --premium-text-muted: #6c757d;
    }

    .new-blog-details-page {
        background-color: #fff;
        color: var(--premium-text);
        font-family: 'Inter', sans-serif;
    }

    /* Hero Section */
    .premium-hero {
        background-color: var(--premium-purple);
        padding: 80px 0;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .premium-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 80% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .premium-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        margin: 20px 0;
        line-height: 1.2;
    }

    .premium-hero .blog-meta {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 0;
    }

    .hero-image-wrap {
        position: relative;
        z-index: 2;
    }
    .main-content-section img {
        width: 100% !important;
        height: auto !important;
    }
        .hero-image-wrap img {
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        height: 330px;
        object-fit: cover;
        object-position: left;
        width: 100%;
    }

    /* Content Layout */
    .main-content-section {
        padding-top: 80px;
        padding-bottom: 80px;
    }

    /* Table of Contents */
    .toc-sidebar {
        position: sticky;
        top: 100px;
        height: fit-content;
    }

    .toc-title {
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    #toc-list {
        border-left: 2px solid #eee;
        padding-left: 20px;
    }

    #toc-list li {
        margin-bottom: 15px;
    }

    #toc-list a {
        color: var(--premium-text-muted);
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: block;
    }

    #toc-list a:hover,
    #toc-list a.active {
        color: var(--premium-purple);
        font-weight: 600;
        transform: translateX(5px);
    }

    /* Summary Box */
    .summary-box {
        background-color: var(--premium-purple-light);
        border: 1px solid rgba(99, 68, 212, 0.1);
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .summary-text h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .summary-text p {
        margin: 5px 0 0;
        color: var(--premium-text-muted);
        font-size: 0.9rem;
    }

    .summary-btn {
        background-color: #e83b26;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .summary-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        color: #fff;
    }

    /* Normal CTA Box (After Summary) */
    .blog-normal-cta-box {
        background: linear-gradient(135deg, #0e0d1a 0%, #1a1733 100%);
        border: 1px solid rgba(132, 94, 247, 0.25);
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .blog-normal-cta-content h5 {
        color: #ffffff;
        margin: 0;
        font-weight: 700;
        font-size: 1.15rem;
    }

    .blog-normal-cta-content p {
        color: #b0b0cb;
        margin: 6px 0 0;
        font-size: 0.92rem;
    }

    .blog-normal-cta-btn {
        background: #845EF7;
        color: #ffffff !important;
        border: none;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        box-shadow: 0 6px 20px rgba(132, 94, 247, 0.4);
    }

    .blog-normal-cta-btn:hover {
        background: #7048e8;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(132, 94, 247, 0.6);
        color: #ffffff !important;
    }

    .blog-normal-cta-btn i {
        transition: transform 0.3s ease;
    }

    .blog-normal-cta-btn:hover i {
        transform: translateX(4px);
    }

    @media (max-width: 768px) {
        .blog-normal-cta-box {
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            padding: 20px;
        }

        .blog-normal-cta-btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Article Body */
    .blog-description {
        font-size: 1.15rem;
        line-height: 1.7;
        color: #333;
    }

    .blog-description h2,
    .blog-description h3 {
        font-weight: 800;
        margin-top: 50px;
        margin-bottom: 25px;
        color: var(--premium-purple-dark);
    }

    .blog-description p {
        margin-bottom: 25px;
    }

    /* Unique Slim Inline CTA Banner - Masterpiece Design */
    .blog-slim-cta {
        position: relative;
        background: linear-gradient(135deg, #120a2e 0%, #1e1147 45%, #2a1463 100%);
        border-radius: 20px;
        padding: 24px 28px;
        margin: 40px 0;
        border: 1px solid rgba(177, 128, 255, 0.35);
        box-shadow: 0 16px 36px -10px rgba(30, 17, 71, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .blog-slim-cta-bg-glow {
        position: absolute;
        top: -60px;
        right: -60px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(133, 91, 255, 0.35) 0%, rgba(232, 59, 38, 0.15) 60%, transparent 80%);
        pointer-events: none;
        filter: blur(20px);
        transition: transform 0.5s ease;
    }

    .blog-slim-cta:hover .blog-slim-cta-bg-glow {
        transform: scale(1.3);
    }

    .blog-slim-cta:hover {
        transform: translateY(-3px);
        border-color: rgba(177, 128, 255, 0.65);
        box-shadow: 0 22px 48px -10px rgba(30, 17, 71, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.35);
    }

    .blog-slim-cta-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .blog-slim-cta-left {
        display: flex;
        align-items: center;
        gap: 18px;
        flex: 1;
        min-width: 0;
    }

    .blog-slim-cta-icon-wrapper {
        position: relative;
        flex-shrink: 0;
    }

    .blog-slim-cta-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(133, 91, 255, 0.25) 100%);
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.35s ease;
    }

    .blog-slim-cta:hover .blog-slim-cta-icon {
        transform: scale(1.08) rotate(4deg);
    }

    .blog-slim-cta-content {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .blog-slim-cta-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #ffda79;
        background: rgba(255, 218, 121, 0.12);
        border: 1px solid rgba(255, 218, 121, 0.25);
        padding: 3px 10px;
        border-radius: 50px;
        width: fit-content;
        margin-bottom: 2px;
    }

    .blog-slim-cta-tag .pulse-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #ffda79;
        box-shadow: 0 0 8px #ffda79;
        animation: pulseTag 2s infinite ease-in-out;
    }

    @keyframes pulseTag {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.7); }
    }

    .blog-slim-cta-title {
        font-size: 1.2rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        line-height: 1.35;
        letter-spacing: -0.3px;
    }

    .blog-slim-cta-desc {
        font-size: 0.9rem;
        color: #d1c8eb;
        margin: 0;
        line-height: 1.45;
    }

    .blog-slim-cta-right {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .blog-slim-cta-btn {
        background: #ffffff;
        color: #1a0b38 !important;
        font-weight: 800;
        font-size: 0.92rem;
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid #ffffff;
    }

    .blog-slim-cta-btn i {
        font-size: 1.1rem;
        transition: transform 0.25s ease;
    }

    .blog-slim-cta-btn:hover {
        background: #f4eeff;
        color: #1a0b38 !important;
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
    }

    .blog-slim-cta-btn:hover i {
        transform: translateX(4px);
    }

    .blog-slim-cta-subtext {
        font-size: 0.75rem;
        color: #b5a9db;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .blog-slim-cta-subtext i {
        color: #38ef7d;
        font-size: 0.8rem;
    }

    @media (max-width: 767px) {
        .blog-slim-cta {
            padding: 20px 18px;
            border-radius: 16px;
        }

        .blog-slim-cta-inner {
            flex-direction: column;
            align-items: flex-start;
            gap: 18px;
        }

        .blog-slim-cta-left {
            align-items: flex-start;
            gap: 14px;
        }

        .blog-slim-cta-title {
            font-size: 1.05rem;
        }

        .blog-slim-cta-desc {
            font-size: 0.85rem;
        }

        .blog-slim-cta-right {
            width: 100%;
            align-items: stretch;
        }

        .blog-slim-cta-btn {
            width: 100%;
            justify-content: center;
            padding: 13px 20px;
        }

        .blog-slim-cta-subtext {
            justify-content: center;
        }
    }

    /* Right Sidebar */
    .right-sidebar {
        display: flex;
        flex-direction: column;
        gap: 30px;
        height: 100%;
        position: relative;
    }

    /* Reliable CSS sticky for bottom sidebar elements */
    .sidebar-sticky-part {
        display: flex;
        flex-direction: column;
        gap: 30px;
        position: -webkit-sticky;
        position: sticky;
        top: 100px;
        z-index: 10;
    }

    .sidebar-card {
        background: #fff;
        border: none;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    /* Author Profile (Bottom) */
    .author-card-bottom {
        background: #fff;
        border: none;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    
    .author-info-wrap {
        display: flex;
        gap: 30px;
        align-items: center;
    }
    
    .author-avatar-col {
        flex-shrink: 0;
    }
    
    .author-avatar-col .author-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .author-desc-col {
        flex-grow: 1;
        text-align: left;
    }

    .author-desc-col h4 {
        font-weight: 800;
        margin-bottom: 10px;
    }

    .author-desc-col p {
        font-size: 0.95rem;
        color: var(--premium-text-muted);
        line-height: 1.6;
        margin-bottom: 0;
    }

    @media (max-width: 767px) {
        .author-info-wrap {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }
        .author-desc-col {
            text-align: center;
        }
        .author-desc-col p {
            margin-bottom: 15px;
        }
        .author-desc-col .d-flex {
            justify-content: center !important;
            flex-direction: column;
            align-items: center !important;
            gap: 15px !important;
        }
    }

    /* Bottom Premium CTA */
    .premium-bottom-cta {
        background: linear-gradient(135deg, var(--premium-purple-dark) 0%, #2a0e5a 100%);
        border-radius: 20px;
        padding: 40px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 15px 35px rgba(26, 11, 56, 0.2);
    }

    .premium-bottom-cta::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -30%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(99, 68, 212, 0.25) 0%, rgba(99, 68, 212, 0) 70%);
        pointer-events: none;
    }

    .premium-bottom-cta::after {
        content: '';
        position: absolute;
        bottom: -50%;
        left: -30%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(232, 59, 38, 0.15) 0%, rgba(232, 59, 38, 0) 70%);
        pointer-events: none;
    }

    .cta-content-wrapper {
        position: relative;
        z-index: 2;
        text-align: left;
    }

    .cta-badge-pill {
        display: inline-block;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        padding: 6px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 50px;
        margin-bottom: 20px;
    }

    .premium-bottom-cta h3 {
        color: #fff;
        line-height: 1.3;
        margin-bottom: 15px;
    }

    .premium-bottom-cta p {
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 30px;
        max-width: 600px;
    }

    .cta-action-area {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cta-primary-btn {
        background: #e83b26;
        color: #fff;
        padding: 14px 30px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(232, 59, 38, 0.3);
        transition: all 0.3s ease;
        border: 2px solid #e83b26;
    }

    .cta-primary-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(232, 59, 38, 0.5);
        background: #fff;
        color: var(--premium-purple-dark);
        border-color: #fff;
    }

    .cta-primary-btn i {
        font-size: 1.25rem;
        transition: transform 0.3s ease;
    }

    .cta-primary-btn:hover i {
        transform: translateX(4px);
    }

    .cta-meta-text {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    @media (max-width: 767px) {
        .premium-bottom-cta {
            padding: 30px 20px;
        }
      
        .cta-action-area {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }
        .cta-primary-btn {
            justify-content: center;
            padding: 10px;
        }
        .cta-meta-text {
            justify-content: center;
        }
    }

    .social-icons {
        display: flex;
        gap: 10px;
    }

    .social-icons a {
        background: #f1f1f1;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .social-icons a:hover {
        background: var(--premium-purple);
        color: #fff;
    }

    /* Ranking CTA Sidebar */
    .ranking-cta-card {
        background-color: #000;
        color: #fff;
        text-align: center;
        padding: 40px 25px;
        border: none;
    }

    .ranking-cta-card img {
        width: 100%;
        margin-bottom: 30px;
    }

    .ranking-cta-card h4 {
        font-weight: 700;
        font-size: 1.4rem;
        margin-bottom: 20px;
    }

    .ranking-cta-btn {
        background-color: #e83b26;
        color: #fff;
        display: block;
        padding: 15px;
        border-radius: 8px;
        font-weight: 800;
        text-decoration: none;
        text-transform: uppercase;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .ranking-cta-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        color: #fff;

    }

    /* Academy Card refined */
    .academy-card {
        background: #000;
        color: #fff;
        padding: 0;
        position: relative;
        border: none;
    }

    .academy-card img {
        width: 100%;
        display: block;
        opacity: 0.8;
    }

    .academy-content {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(0, 0, 0, 0.4);
    }

    .academy-title {
        font-weight: 800;
        font-size: 1.2rem;
        margin-bottom: 15px;
        text-align: center;
        line-height: 1.2;
    }

    .academy-content .join-btn {
        background: #ff4d4d;
        color: #fff;
        padding: 8px 20px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    /* Share Section */
    .share-sidebar-box {
        padding-top: 20px;
    }

    .share-title {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .share-buttons {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .share-btn {
        width: 40px;
        height: 40px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
        text-decoration: none;
        transition: transform 0.3s ease;
    }

    .share-btn:hover {
        transform: translateY(-3px);
        color: #fff;
    }

    .share-tw {
        background-color: #1DA1F2;
    }

    .share-fb {
        background-color: #4267B2;
    }

    .share-li {
        background-color: #0077b5;
    }

    .share-count {
        margin-left: 15px;
        font-size: 0.8rem;
        color: #999;
    }

    .share-count strong {
        color: #333;
        font-size: 1.1rem;
        display: block;
    }

    /* Related Blogs */
    .latest--blogs {
        background-color: var(--premium-gray);
        padding-top: 80px;
        padding-bottom: 80px;
    }

    .latest--blogs h2 {
        font-weight: 800;
        margin-bottom: 40px;
    }

    .blog-box {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .blog-box:hover {
        transform: translateY(-10px);
    }

    .blog-box-img {
        height: 200px;
        overflow: hidden;
    }

    .blog-box-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .blog-box-txt {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .blog-box-txt .blog-date {
        color: var(--premium-purple);
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 10px;
    }

    .blog-box-txt h6 {
        font-weight: 700;
        font-size: 1.2rem;
        line-height: 1.4;
        margin-bottom: 15px;
    }

    .blog-box-txt p {
        color: var(--premium-text-muted);
        font-size: 0.95rem;
        margin-bottom: 20px;
    }

    .blog-box-link a {
        color: var(--premium-purple);
        font-weight: 700;
        text-decoration: none;
        font-size: 0.9rem;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    @media (max-width: 991px) {
        .premium-hero {
            padding: 40px 0;
            text-align: center;
        }

        .premium-hero .text-start {
            text-align: center !important;
        }

        .premium-hero .blog-meta {
            text-align: center;
            display: block;
        }

        .premium-hero h1 {
            font-size: 1.7rem;
            margin: 15px 0;
        }

        .hero-image-wrap {
            margin-top: 30px;
            padding: 0 0px;
            /* Added side gap */
        }

        .hero-image-wrap img {
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            height: auto;
            border-radius: 0px;
        }

        .main-content-section {
            padding-top: 40px;
        }

        .toc-sidebar {
            display: none;
        }

        .inline-cta-banner {
            flex-direction: column;
            gap: 20px;
        }

        .summary-box {
            flex-direction: column;
            gap: 20px;
        }
    }
</style>

<?php
$isArabic = !empty($blog['is_arabic']);

$t = [
    'hero_tag' => $isArabic ? 'مدونة' : 'Blog',
    'by' => $isArabic ? 'بواسطة' : 'by',
    'author_name' => $isArabic ? 'مادهافان أ' : 'Madhavan A',
    'published' => $isArabic ? 'نُشر في:' : 'Published:',
    'toc_title' => $isArabic ? 'محتويات المقال' : 'Contents',
    'summary_title' => $isArabic ? 'هل تريد ملخصاً سريعاً؟' : 'Want a Quick Summary?',
    'summary_desc' => $isArabic ? 'لخّص هذا المقال فوراً باستخدام ChatGPT.' : 'Summarize this article instantly with ChatGPT.',
    'summary_btn' => $isArabic ? 'تلخيص بالذكاء الاصطناعي' : 'Summarize with AI',
    'summary_prompt' => $isArabic ? 'يرجى تلخيص هذا المقال باللغة العربية: ' : 'Please summarize this article for me: ',
    'slim_tag' => $isArabic ? 'مدفوع بالنتائج' : 'Performance Driven',
    'slim_title' => $isArabic ? 'هل تبحث عن نمو تجاري ملموس؟' : 'Looking for Measurable Business Growth?',
    'slim_desc' => $isArabic ? 'شارك براند ستوري للتميز الرقمي والإبداعي المتكامل في دبي والإمارات.' : 'Partner with BrandStory for end-to-end digital & creative excellence.',
    'slim_btn' => $isArabic ? 'تحدث مع خبرائنا' : 'Talk to Our Experts',
    'slim_sub' => $isArabic ? 'حلول قائمة على البيانات لعائد استثمار حقيقي' : 'Data-driven ROI solutions',
    'author_bio' => $isArabic ? 'مادهافان أ هو خبير في التسويق الرقمي ومتخصص في تحسين محركات البحث (SEO)، يتمتع بخبرة تزيد عن 8 سنوات في تحقيق النمو الطبيعي والظهور في محركات البحث. يركز على بناء استراتيجيات قائمة على البيانات وتحسين أداء المحتوى وتحقيق نتائج ملموسة عبر مختلف المجالات الرقمية.' : 'Madhavan A is a digital marketing expert with a strong SEO specialisation, bringing 8+ years of hands-on experience in driving organic growth and search visibility. He focuses on building data-driven strategies, optimising content performance, and delivering measurable results across competitive digital landscapes.',
    'view_profile' => $isArabic ? 'عرض الملف الشخصي' : 'View Profile',
    'sidebar_growth_title' => $isArabic ? 'هل تبحث عن النمو الرقمي؟' : 'Are You Looking for Growth?',
    'sidebar_growth_desc' => $isArabic ? 'تدقيق تسويقي رقمي فوري ومجاني لتحسين الأداء والمبيعات.' : 'Free instant digital marketing audit and improve performance.',
    'sidebar_growth_btn' => $isArabic ? 'احصل على التقييم اليوم' : 'Get Graded Today',
    'sidebar_seo_title' => $isArabic ? 'خدمات السيو الاحترافية' : 'Expert SEO Services',
    'sidebar_seo_btn' => $isArabic ? 'اعرف المزيد' : 'Know More',
    'share_title' => $isArabic ? 'شارك هذا المقال' : 'Share this article',
    'cta_sec_title' => $isArabic ? 'حوّل نموك الرقمي مع براند ستوري' : 'Transform Your Digital Growth with BrandStory',
    'cta_sec_desc' => $isArabic ? 'من خدمات السيو، والإعلانات الممولة، والتسويق عبر وسائل التواصل، وصناعة المحتوى، إلى تطوير المواقع، والهوية التجارية، وجلب العملاء المحتملين، تقدم براند ستوري خدمات تسويق رقمي قائمة على النتائج في دبي وجميع أنحاء الإمارات.' : 'From SEO, PPC, social media marketing, and content marketing to website development, branding, and lead generation, BrandStory delivers result-driven digital marketing services in Dubai and across the UAE, helping businesses attract, engage, and convert more customers.',
    'call_us' => $isArabic ? 'اتصل بنا الآن' : 'Call Us Now',
    'contact_us' => $isArabic ? 'تواصل معنا' : 'Contact Us',
    'logos_title' => $isArabic ? 'موثوق به من قبل أكثر من 1000 علامة تجارية رائدة في دبي وعالمياً بما في ذلك:' : 'Trusted by 1000+ leading brands in Dubai and globally including:',
    'related_blogs' => $isArabic ? 'مقالات ذات صلة' : 'Related Blogs',
    'read_more' => $isArabic ? 'اقرأ المزيد' : 'Read more',
];

if (!function_exists('formatDisplayDate')) {
    function formatDisplayDate($dateStr, $isArabic = false) {
        if (!$isArabic) {
            return date('F d, Y', strtotime($dateStr));
        }
        $timestamp = strtotime($dateStr);
        $months = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
        ];
        $day = date('j', $timestamp);
        $month = $months[(int)date('n', $timestamp)] ?? '';
        $year = date('Y', $timestamp);
        return "{$day} {$month} {$year}";
    }
}
?>

<?php if ($isArabic): ?>
<!-- Load Google Arabic Font Cairo -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<style>
    .new-blog-details-page.arabic-rtl {
        direction: rtl;
        text-align: right;
        font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    }
    .new-blog-details-page.arabic-rtl h1,
    .new-blog-details-page.arabic-rtl h2,
    .new-blog-details-page.arabic-rtl h3,
    .new-blog-details-page.arabic-rtl h4,
    .new-blog-details-page.arabic-rtl h5,
    .new-blog-details-page.arabic-rtl h6,
    .new-blog-details-page.arabic-rtl p,
    .new-blog-details-page.arabic-rtl a,
    .new-blog-details-page.arabic-rtl span,
    .new-blog-details-page.arabic-rtl div,
    .new-blog-details-page.arabic-rtl button,
    .new-blog-details-page.arabic-rtl input {
        font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    }
    .new-blog-details-page.arabic-rtl .premium-hero .text-start {
        text-align: right !important;
    }
    .new-blog-details-page.arabic-rtl #toc-list {
        border-left: none;
        border-right: 2px solid #eee;
        padding-left: 0;
        padding-right: 20px;
    }
    .new-blog-details-page.arabic-rtl #toc-list a:hover,
    .new-blog-details-page.arabic-rtl #toc-list a.active {
        transform: translateX(-5px);
    }
    .new-blog-details-page.arabic-rtl .summary-box {
        flex-direction: row-reverse;
    }
    .new-blog-details-page.arabic-rtl .blog-slim-cta-inner {
        flex-direction: row-reverse;
    }
    .new-blog-details-page.arabic-rtl .blog-slim-cta-left {
        flex-direction: row;
    }
    .new-blog-details-page.arabic-rtl .blog-slim-cta-btn i,
    .new-blog-details-page.arabic-rtl .blog-box-link i {
        transform: scaleX(-1);
    }
    .new-blog-details-page.arabic-rtl .author-desc-col .d-flex {
        flex-direction: row-reverse;
    }
    .new-blog-details-page.arabic-rtl .author-desc-col a i {
        transform: scaleX(-1);
    }
    .new-blog-details-page.arabic-rtl .share-buttons {
        justify-content: flex-start;
    }
    .new-blog-details-page.arabic-rtl .blog-description {
        text-align: right;
    }
    .new-blog-details-page.arabic-rtl .blog-description ul,
    .new-blog-details-page.arabic-rtl .blog-description ol {
        padding-right: 25px;
        padding-left: 0;
    }
    @media (max-width: 991px) {
        .new-blog-details-page.arabic-rtl .premium-hero .text-start {
            text-align: center !important;
        }
        .new-blog-details-page.arabic-rtl .summary-box {
            flex-direction: column;
        }
    }
</style>
<?php endif; ?>

<!-- Load Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" media="print" onload="this.media='all'">

<div class="new-blog-details-page <?= $isArabic ? 'arabic-rtl' : '' ?>" <?= $isArabic ? 'dir="rtl"' : '' ?>>
    <section class="premium-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 text-start">
                    <h4 class="text-uppercase mb-3" style="letter-spacing: 2px; font-weight: 600; opacity: 0.8;"><?= $t['hero_tag'] ?></h4>
                    <h1><?= htmlspecialchars($blog['title']) ?></h1>
                    <div class="blog-meta">
                        <?= $t['by'] ?> <strong><a href="<?= base_url('author/madhavan-a') ?>" style="color:inherit; text-decoration:underline; font-weight:700;"><?= $t['author_name'] ?></a></strong> &bull; <?= $t['published'] ?> <?= formatDisplayDate($blog['created_at'], $isArabic) ?>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-image-wrap">
                        <?php if (!empty($blog['image'])): ?>
                            <img src="<?= base_url($blog['image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>">
                        <?php else: ?>
                            <img src="<?= base_url('assets/images/blog/default.jpg') ?>" alt="Default Blog Image">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="main-content-section">
        <div class="container">
            <div class="row">
                <!-- Left Sidebar: TOC -->
                <div class="col-lg-2">
                    <div class="toc-sidebar d-lg-block d-none">
                        <div class="toc-title"><?= $t['toc_title'] ?></div>
                        <ul class="list-unstyled" id="toc-list">
                            <!-- JS will populate this -->
                        </ul>
                    </div>
                </div>

                <!-- Center Content -->
                <div class="col-lg-7">
                    <div class="summary-box">
                        <div class="summary-text">
                            <h5><?= $t['summary_title'] ?></h5>
                            <p><?= $t['summary_desc'] ?></p>
                        </div>
                        <a href="https://chatgpt.com/?q=<?= urlencode($t['summary_prompt'] . current_url()) ?>" target="_blank" class="summary-btn"><?= $t['summary_btn'] ?></a>
                    </div>

                    <div id="tabel-00" class="blog-description">
                        <?= $blog['description'] ?>

                        <!-- End of Article Slim CTA Banner -->
                        <div class="blog-slim-cta">
                            <div class="blog-slim-cta-bg-glow"></div>
                            <div class="blog-slim-cta-inner">
                                <div class="blog-slim-cta-left">
                                    <div class="blog-slim-cta-icon-wrapper">
                                        <div class="blog-slim-cta-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="url(#starGrad1)" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <defs>
                                                    <linearGradient id="starGrad1" x1="2" y1="2" x2="22" y2="21" gradientUnits="userSpaceOnUse">
                                                        <stop stop-color="#FFD700"/>
                                                        <stop offset="1" stop-color="#FF5E62"/>
                                                    </linearGradient>
                                                </defs>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="blog-slim-cta-content">
                                        <div class="blog-slim-cta-tag">
                                            <span class="pulse-dot"></span>
                                            <span><?= $t['slim_tag'] ?></span>
                                        </div>
                                        <h4 class="blog-slim-cta-title"><?= $t['slim_title'] ?></h4>
                                        <p class="blog-slim-cta-desc"><?= $t['slim_desc'] ?></p>
                                    </div>
                                </div>
                                <div class="blog-slim-cta-right">
                                    <a href="<?= route('contact') ?>" class="blog-slim-cta-btn">
                                        <span><?= $t['slim_btn'] ?></span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <div class="blog-slim-cta-subtext">
                                        <i class="bi bi-check-circle-fill"></i> <?= $t['slim_sub'] ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Author Profile -->
                    <div class="author-card-bottom mt-5">
                        <div class="author-info-wrap">
                            <div class="author-avatar-col">
                                <a href="<?= base_url('author/madhavan-a') ?>"><img src="<?= base_url('assets/images/dynamic/madhavan-a.jpeg') ?>" alt="<?= htmlspecialchars($t['author_name']) ?>" class="author-img" style="transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"></a>
                            </div>
                            <div class="author-desc-col">
                                <h4><a href="<?= base_url('author/madhavan-a') ?>" style="color:inherit; text-decoration:none; transition: color 0.2s ease;" onmouseover="this.style.color='var(--premium-purple)'" onmouseout="this.style.color='inherit'"><?= $t['author_name'] ?></a></h4>
                                <p><?= $t['author_bio'] ?></p>
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                                    <div class="social-icons">
                                        <a href="https://in.linkedin.com/in/madhavan-a-850207155" target="_blank"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                    <a href="<?= base_url('author/madhavan-a') ?>" style="color:var(--premium-purple); font-weight:700; text-decoration:none; font-size:0.85rem; text-transform:uppercase; display:flex; align-items:center; gap:5px; transition: gap 0.2s ease;" onmouseover="this.style.gap='8px'" onmouseout="this.style.gap='5px'"><?= $t['view_profile'] ?> <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="col-lg-3" id="right-sidebar-col" style="position: relative;">
                    <div class="right-sidebar" id="right-sidebar">
                        <!-- Bottom Sticky Part -->
                        <div class="sidebar-sticky-part" id="sidebar-sticky-bottom">
                            <div class="sidebar-card ranking-cta-card">
                                <img src="<?= base_url('assets/images/dynamic/WebsiteGrader.gif') ?>" alt="Ranking Gauge">
                                <h4><?= $t['sidebar_growth_title'] ?></h4>
                                <p class="mb-4"><?= $t['sidebar_growth_desc'] ?></p>
                                <a href="<?= route('contact') ?>" class="ranking-cta-btn"><?= $t['sidebar_growth_btn'] ?></a>
                            </div>
                            <div class="sidebar-card academy-card">
                                <img src="<?= base_url('assets/images/seo-video-thumbnail.jpg') ?>" alt="Academy">
                                <div class="academy-content">
                                    <div class="academy-title"><?= $t['sidebar_seo_title'] ?></div>
                                    <a href="/seo-services-company-in-dubai/" class="join-btn"><?= $t['sidebar_seo_btn'] ?></a>
                                </div>
                            </div>

                            <div class="share-sidebar-box">
                                <div class="share-title"><?= $t['share_title'] ?></div>
                                <div class="share-buttons">
                                    <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>&text=<?= urlencode($blog['title']) ?>" target="_blank" class="share-btn share-tw"><i class="bi bi-twitter"></i></a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" target="_blank" class="share-btn share-fb"><i class="bi bi-facebook"></i></a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(current_url()) ?>" target="_blank" class="share-btn share-li"><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="premium-blog-cta-sec">
        <style>
            .premium-blog-cta-sec {
                background: linear-gradient(135deg, #a15bff 0%, #762ad1 100%);
                padding: 85px 0 75px;
                color: #ffffff;
                font-family: 'Poppins', sans-serif;
                text-align: center;
                position: relative;
                overflow: hidden;
                border-top: 1px solid rgba(255, 255, 255, 0.05);
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            /* Subtle glowing dots in background */
            .premium-blog-cta-sec::before {
                content: '';
                position: absolute;
                top: -10%;
                left: 20%;
                width: 300px;
                height: 300px;
                background: radial-gradient(circle, rgba(133, 91, 255, 0.12) 0%, rgba(133, 91, 255, 0) 70%);
                pointer-events: none;
            }

            .premium-blog-cta-sec::after {
                content: '';
                position: absolute;
                bottom: -10%;
                right: 20%;
                width: 350px;
                height: 350px;
                background: radial-gradient(circle, rgba(0, 242, 254, 0.08) 0%, rgba(0, 242, 254, 0) 70%);
                pointer-events: none;
            }

            .premium-blog-cta-sec .container {
                position: relative;
                z-index: 5;
                max-width: 960px;
            }

            .premium-blog-cta-sec .cta-badge {
                display: inline-block;
                font-size: 20px;
                font-weight: 700;
                color: #38bdf8;
                background: linear-gradient(135deg, #38bdf8 0%, #34d399 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                text-transform: uppercase;
                letter-spacing: 2.5px;
                margin-bottom: 20px;
                font-family: 'Poppins', sans-serif;
            }

            .premium-blog-cta-sec .cta-main-title {
                font-size: 44px;
                font-weight: 800;
                line-height: 1.25;
                color: #ffffff;
                margin-bottom: 25px;
                letter-spacing: -0.8px;
            }

            .premium-blog-cta-sec .cta-description {
                font-size: 17px;
                line-height: 1.7;
                color: rgba(255, 255, 255, 1);
                max-width: 820px;
                margin: 0 auto 45px;
                font-weight: 400;
            }

            /* Two buttons row styling */
            .premium-blog-cta-sec .cta-btn-wrap {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 20px;
                margin-bottom: 60px;
            }

            .premium-blog-cta-sec .btn-cta-primary {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: #e83b26;
                color: #fff;
                font-size: 15px;
                font-weight: 700;
                padding: 16px 36px;
                border-radius: 50px;
                text-transform: uppercase;
                letter-spacing: 1px;
                text-decoration: none;
                transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
                box-shadow: 0 4px 15px rgba(232, 59, 38, 0.25);
                border: 2px solid #e83b26;
            }

            .premium-blog-cta-sec .btn-cta-primary:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 24px rgba(232, 59, 38, 0.25);
                background: #000;
                color: #fff;
            }

            .premium-blog-cta-sec .btn-cta-secondary {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: rgba(255, 255, 255, 0.04);
                color: #ffffff;
                font-size: 15px;
                font-weight: 700;
                padding: 16px 36px;
                border-radius: 50px;
                text-transform: uppercase;
                letter-spacing: 1px;
                text-decoration: none;
                border: 2px solid #000;
                transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            }

            .premium-blog-cta-sec .btn-cta-secondary:hover {
                transform: translateY(-3px);
                background: #000;
                color: #fff;
                box-shadow: 0 8px 24px rgba(255, 255, 255, 0.15);
            }

            /* Logos block styling */
            .premium-blog-cta-sec .logos-title {
                font-size: 14px;
                color: rgba(255, 255, 255, 1);
                font-style: italic;
                margin-bottom: 25px;
                letter-spacing: 0.5px;
            }

            .premium-blog-cta-sec .logos-row {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-wrap: wrap;
                gap: 45px;
                transition: opacity 0.3s ease;
            }

            .premium-blog-cta-sec .logo-item {
                height: 50px;
                display: flex;
                align-items: center;
                transition: transform 0.3s ease;
            }

            .premium-blog-cta-sec .logo-item:hover {
                transform: scale(1.08);
            }

            .premium-blog-cta-sec .logo-item svg,
            .premium-blog-cta-sec .logo-item img {
                fill: #ffffff;
                max-height: 100%;
                width: auto;
                object-fit: contain;
                filter: brightness(0) invert(1);
            }

            @media (max-width: 767px) {
                .premium-blog-cta-sec {
                    padding: 60px 0;
                }
                .premium-blog-cta-sec .cta-main-title {
                    font-size: 28px;
                }
                .premium-blog-cta-sec .cta-description {
                    font-size: 15px;
                    margin-bottom: 35px;
                }
                .premium-blog-cta-sec .cta-btn-wrap {
                    flex-direction: column;
                    gap: 15px;
                    margin-bottom: 45px;
                }
                .premium-blog-cta-sec .btn-cta-primary,
                .premium-blog-cta-sec .btn-cta-secondary {
                    width: 100%;
                    justify-content: center;
                    padding: 14px 28px;
                }
                .premium-blog-cta-sec .logos-row {
                    gap: 30px;
                }
                .premium-blog-cta-sec .logo-item {
                    height: 22px;
                }
            }
        </style>

        <div class="container">
            <h2 class="cta-main-title"><?= $t['cta_sec_title'] ?></h2>
            <p class="cta-description">
                <?= $t['cta_sec_desc'] ?>
            </p>

            <div class="cta-btn-wrap">
                <a href="tel:+971522831655" class="btn-cta-primary">
                    <i class="bi bi-telephone-fill"></i> <?= $t['call_us'] ?>
                </a>
                <a href="<?= route('contact') ?>" class="btn-cta-secondary">
                    <i class="bi bi-chat-left-text-fill"></i> <?= $t['contact_us'] ?>
                </a>
            </div>

            <div class="logos-block">
                <p class="logos-title"><?= $t['logos_title'] ?></p>
                <div class="logos-row">
                    <!-- Client Logo 4 -->
                    <div class="logo-item" title="Client Logo 4">
                        <img src="<?= base_url('assets/images/clients/logo-4.png') ?>" alt="Client Logo">
                    </div>

                    <!-- Client Logo 5 -->
                    <div class="logo-item" title="Client Logo 5">
                        <img src="<?= base_url('assets/images/clients/logo-5.png') ?>" alt="Client Logo">
                    </div>

                    <!-- Client Logo 7 -->
                    <div class="logo-item" title="Client Logo 7">
                        <img src="<?= base_url('assets/images/clients/logo-7.png') ?>" alt="Client Logo">
                    </div>

                    <!-- Client Logo 2 -->
                    <div class="logo-item" title="Client Logo 2">
                        <img src="<?= base_url('assets/images/clients/logo-2.png') ?>" alt="Client Logo">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Blogs Section -->
    <section class="latest--blogs">
        <div class="container">
            <h2 class="text-center <?= $isArabic ? 'text-md-end' : 'text-md-start' ?>"><?= $t['related_blogs'] ?></h2>
            <div class="row gy-4 gx-lg-5">
                <?php if (!empty($related_blogs)): ?>
                    <?php foreach ($related_blogs as $related_blog): ?>
                        <div class="col-md-4">
                            <div class="blog-box">
                                <div class="blog-box-img">
                                    <?php if (!empty($related_blog['image'])): ?>
                                        <img src="<?= base_url($related_blog['image']) ?>" alt="<?= htmlspecialchars($related_blog['title']) ?>">
                                    <?php else: ?>
                                        <img src="<?= base_url('assets/images/blog/default.jpg') ?>" alt="Default Blog Image">
                                    <?php endif; ?>
                                </div>
                                <div class="blog-box-txt">
                                    <div class="blog-date"><?= formatDisplayDate($related_blog['created_at'], $isArabic) ?></div>
                                    <h6>
                                        <?php
                                        $relUrl = base_url('blogs/' . $related_blog['slug'] . '/');
                                        ?>
                                        <a href="<?= $relUrl ?>" style="text-decoration:none;color:#000">
                                            <?= htmlspecialchars($related_blog['title']) ?>
                                        </a>
                                    </h6>
                                    <p><?= htmlspecialchars(substr(strip_tags($related_blog['description']), 0, 120)) ?>...</p>
                                    <div class="blog-box-link">
                                        <a href="<?= $relUrl ?>"><?= $t['read_more'] ?> <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const contentContainer = document.querySelector('.blog-description');
        const tocContainer = document.getElementById('toc-list');
        if (!contentContainer || !tocContainer) return;

        // Find only h2 headings
        const headers = contentContainer.querySelectorAll('h2');

        // Ensure headings have a scroll margin
        const style = document.createElement('style');
        style.innerHTML = '.blog-description h2 { scroll-margin-top: 100px; }';
        document.head.appendChild(style);

        // Add headings to TOC
        headers.forEach((header, idx) => {
            if (!header.id) {
                header.id = 'heading-' + idx;
            }
            const li = document.createElement('li');
            const a = document.createElement('a');
            a.href = '#' + header.id;
            a.textContent = header.textContent.trim();
            li.appendChild(a);
            tocContainer.appendChild(li);
        });

        const navLinks = tocContainer.querySelectorAll('li a');
        const offset = 100;

        // Smooth scrolling
        navLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetEl = document.getElementById(targetId);
                if (targetEl) {
                    const top = targetEl.getBoundingClientRect().top + window.pageYOffset - (offset - 20);
                    window.scrollTo({
                        top,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Active section detection
        function getActiveSection() {
            let closestSection = null;
            let closestDistance = window.innerHeight;
            headers.forEach(section => {
                const rect = section.getBoundingClientRect();
                const distance = Math.abs(rect.top - offset);
                if (rect.top <= offset + 50 && distance < closestDistance) {
                    closestDistance = distance;
                    closestSection = section;
                }
            });
            if (closestSection) {
                const id = closestSection.id;
                navLinks.forEach(link => {
                    link.classList.toggle('active', link.getAttribute('href') === `#${id}`);
                });
            }
        }

        window.addEventListener('scroll', getActiveSection);
        getActiveSection();
    });
</script>
