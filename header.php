<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#115c38">
    <?php wp_head(); ?>
    <style>
        /* التنسيقات المخصصة للوجو الجديد المدمج لضمان التجاوب الفوري الذكي */
        .zaytoon-logo-wrapper {
            display: inline-block;
            max-width: 100%;
            transition: all 0.3s ease-in-out;
        }
        
        .zaytoon-responsive-logo {
            max-width: 100%;
            height: auto;
            max-height: 110px; /* الارتفاع المثالي المتناسق مع أزرار الهيدر على الديسكتوب */
            object-fit: contain;
            display: block;
            transition: transform 0.3s ease;
        }

        .zaytoon-logo-wrapper:hover .zaytoon-responsive-logo {
            transform: scale(1.03); /* تأثير حركة مرن جداً عند مرور الماوس */
        }

        /* التجاوب والتصغير الذكي عند التصفح من الجوال والأجهزة الذكية */
        @media (max-width: 992px) {
            .zaytoon-responsive-logo {
                max-height: 85px; /* تصغير متوازن على التابلت */
            }
        }

        @media (max-width: 768px) {
            .logo-area {
                width: 100%;
                display: flex;
                justify-content: center; /* توسيط اللوجو بمنتصف الهيدر تلقائياً على الشاشات الصغيرة */
                margin-bottom: 10px;
            }
            .zaytoon-responsive-logo {
                max-height: 65px; /* تصغير متناسق مريح جداً للعين على شاشات الهواتف لمنع خروج الأبعاد */
            }
        }
    </style>
</head>
<body <?php body_class(); ?>>

<div class="luxury-topbar">
    <div class="container">
        <div class="topbar-right">
            <i class="fas fa-calendar-alt"></i>
            <span class="current-date"><?php echo wp_date('l, d F Y'); ?></span>
        </div>
        <div class="topbar-center">
            <span class="gov-badge"><i class="fas fa-shield-alt"></i> المنصة الرسمية المعتمدة</span>
        </div>
        <div class="topbar-left">
            <div class="social-icons-top">
                <a href="<?php echo esc_url(get_theme_mod('alzaytoon_facebook', '#')); ?>" target="_blank" aria-label="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('alzaytoon_whatsapp', '')); ?>" target="_blank" aria-label="واتساب"><i class="fab fa-whatsapp"></i></a>
                <a href="<?php echo esc_url(get_theme_mod('alzaytoon_telegram', '#')); ?>" target="_blank" aria-label="تليجرام"><i class="fab fa-telegram-plane"></i></a>
            </div>
        </div>
    </div>
</div>

<header class="luxury-header">
    <div class="container">
        <div class="logo-area">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="zaytoon-logo-wrapper">
                <img src="http://alzayton.website/wp-content/uploads/2026/06/newlogoalzayton.png" alt="<?php bloginfo('name'); ?>" class="zaytoon-responsive-logo">
            </a>
        </div>
        
        <div class="header-actions">
            <button class="action-btn help-btn" onclick="openGovModal('help')">
                <i class="fas fa-hand-holding-heart"></i>
                <div class="btn-text">
                    <strong>تقديم مناشدة</strong>
                    <small>الديوان الإلكتروني</small>
                </div>
            </button>
            <button class="action-btn lost-btn" onclick="openGovModal('lost')">
                <i class="fas fa-search-location"></i>
                <div class="btn-text">
                    <strong>الإبلاغ عن مفقود</strong>
                    <small>بوابة المفقودات</small>
                </div>
            </button>
        </div>
        
        <button class="mobile-menu-trigger" id="mobileMenuTrigger">
            <span class="menu-icon">
                <span></span><span></span><span></span>
            </span>
            <span class="menu-text">القائمة</span>
        </button>
    </div>
</header>

<nav class="luxury-nav">
    <div class="container">
        <div class="nav-desktop">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'nav-menu-desktop',
                    'depth'          => 1,
                ) );
            } else {
                ?>
                <ul class="nav-menu-desktop">
                    <li><a href="<?php echo home_url(); ?>"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('news'); ?>"><i class="far fa-newspaper"></i> أخبار الحي</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('events'); ?>"><i class="far fa-calendar-alt"></i> الفعاليات</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('help'); ?>"><i class="fas fa-hand-holding-heart"></i> المناشدات</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('person'); ?>"><i class="fas fa-user-tie"></i> شخصية الأسبوع</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('lost'); ?>"><i class="fas fa-search-location"></i> المفقودات</a></li>
                </ul>
                <?php
            }
            ?>
        </div>
        
        <a href="tel:<?php echo esc_attr(get_theme_mod('alzaytoon_phone', '')); ?>" class="nav-contact-phone">
            <i class="fas fa-phone-alt"></i> <span>اتصل بنا</span>
        </a>
    </div>
    
    <div class="mobile-slide-menu" id="mobileSlideMenu">
        <div class="slide-menu-header">
            <div class="slide-logo">
                <i class="fas fa-tree"></i>
                <span>شبكة حي الزيتون</span>
            </div>
            <button class="close-menu-btn" id="closeMenuBtn"><i class="fas fa-times"></i></button>
        </div>
        <div class="slide-menu-body">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'mobile-nav-list',
                    'depth'          => 1,
                ) );
            } else {
                ?>
                <ul class="mobile-nav-list">
                    <li><a href="<?php echo home_url(); ?>"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('news'); ?>"><i class="far fa-newspaper"></i> أخبار الحي</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('events'); ?>"><i class="far fa-calendar-alt"></i> الفعاليات</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('help'); ?>"><i class="fas fa-hand-holding-heart"></i> المناشدات</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('person'); ?>"><i class="fas fa-user-tie"></i> شخصية الأسبوع</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('lost'); ?>"><i class="fas fa-search-location"></i> المفقودات</a></li>
                </ul>
                <?php
            }
            ?>
            
            <div class="slide-menu-actions">
                <button class="slide-action-btn help" onclick="openGovModal('help'); closeSlideMenu();">
                    <i class="fas fa-hand-holding-heart"></i> مناشدة جديدة
                </button>
                <button class="slide-action-btn lost" onclick="openGovModal('lost'); closeSlideMenu();">
                    <i class="fas fa-search-location"></i> إبلاغ عن مفقود
                </button>
                <button class="slide-action-btn news" onclick="openGovModal('news'); closeSlideMenu();">
                    <i class="fas fa-camera"></i> إرسال خبر
                </button>
            </div>
            
            <div class="slide-menu-social">
                <a href="<?php echo esc_url(get_theme_mod('alzaytoon_facebook', '#')); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://wa.me/<?php echo esc_attr(get_theme_mod('alzaytoon_whatsapp', '')); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="<?php echo esc_url(get_theme_mod('alzaytoon_telegram', '#')); ?>" target="_blank"><i class="fab fa-telegram-plane"></i></a>
                <a href="tel:<?php echo esc_attr(get_theme_mod('alzaytoon_phone', '')); ?>"><i class="fas fa-phone-alt"></i></a>
            </div>
        </div>
    </div>
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
</nav>

<script>
// قائمة الجوال المنزلقة
const mobileTrigger = document.getElementById('mobileMenuTrigger');
const slideMenu = document.getElementById('mobileSlideMenu');
const menuOverlay = document.getElementById('mobileMenuOverlay');
const closeMenuBtn = document.getElementById('closeMenuBtn');

function openSlideMenu() {
    slideMenu.classList.add('active');
    menuOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeSlideMenu() {
    slideMenu.classList.remove('active');
    menuOverlay.classList.remove('active');
    document.body.style.overflow = '';
}

if(mobileTrigger) mobileTrigger.addEventListener('click', openSlideMenu);
if(closeMenuBtn) closeMenuBtn.addEventListener('click', closeSlideMenu);
if(menuOverlay) menuOverlay.addEventListener('click', closeSlideMenu);

// إغلاق القائمة عند الضغط على رابط داخلي
document.querySelectorAll('.mobile-nav-list a, .slide-action-btn').forEach(link => {
    link.addEventListener('click', () => {
        setTimeout(closeSlideMenu, 150);
    });
});

// تأثير الهيدر عند التمرير
window.addEventListener('scroll', () => {
    const header = document.querySelector('.luxury-header');
    if(window.scrollY > 50) {
        header.classList.add('header-scrolled');
    } else {
        header.classList.remove('header-scrolled');
    }
});
</script>​-