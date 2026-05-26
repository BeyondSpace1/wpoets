$(document).ready(function() {
    let desktopSlider = $('#desktop-slider');
    let isDesktop = $(window).width() >= 768;

    // Initialize Desktop Slider
    function initDesktopSlider() {
        if (desktopSlider.hasClass('slick-initialized')) {
            desktopSlider.slick('unslick');
        }
        
        desktopSlider.slick({
            dots: true,
            infinite: true,
            speed: 400,
            fade: true,
            cssEase: 'cubic-bezier(0.7, 0, 0.3, 1)',
            arrows: true,
            autoplay: true,
            autoplaySpeed: 5000
        });

        // Sync image on change
        desktopSlider.on('afterChange', function(event, slick, currentSlide) {
            let activeSlide = $(slick.$slides[currentSlide]);
            let imageUrl = activeSlide.data('image');
            updateSyncImage(imageUrl);
        });
    }

    // Update the large sync image with a fade effect
    function updateSyncImage(url) {
        const $img = $('#sync-image');
        $img.fadeOut(200, function() {
            $img.attr('src', url).fadeIn(300);
        });
    }

    // Initialize Mobile Sliders
    function initMobileSlider(categoryId) {
        let mobileContainer = $(`#mobile-slider-${categoryId}`);
        if (mobileContainer.hasClass('slick-initialized')) {
            mobileContainer.slick('unslick');
        }

        mobileContainer.slick({
            dots: true,
            arrows: false,
            infinite: true,
            speed: 400,
            autoplay: true
        });
    }

    // Load Items via AJAX
    function loadCategoryItems(categoryId, target) {
        const $container = target === 'desktop' ? $('.main-content') : $(`#collapse-${categoryId}`);
        $container.addClass('loading-overlay');

        $.ajax({
            url: `api/items.php?category_id=${categoryId}`,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const data = response.data;
                    if (target === 'desktop') {
                        let html = '';
                        data.forEach(item => {
                            html += `
                                <div class="slide-item" data-image="${item.image_url}">
                                    <h2 class="display-6 fw-bold mb-4">${item.title}</h2>
                                    <p class="lead text-secondary">${item.description}</p>
                                </div>
                            `;
                        });
                        desktopSlider.html(html);
                        initDesktopSlider();
                        updateSyncImage(data[0].image_url);
                    } else if (target === 'mobile') {
                        let html = '';
                        data.forEach(item => {
                            html += `
                                <div class="mobile-slide-item" style="background-image: url('${item.image_url}')">
                                    <div class="mobile-slide-content">
                                        <h3 class="h4 fw-bold mb-2">${item.title}</h3>
                                        <p class="mb-0 text-white-50 small">${item.description}</p>
                                    </div>
                                </div>
                            `;
                        });
                        $(`#mobile-slider-${categoryId}`).html(html);
                        initMobileSlider(categoryId);
                    }
                }
            },
            error: function(xhr) {
                console.error("Failed to load items:", xhr.responseJSON ? xhr.responseJSON.message : "Server error");
            },
            complete: function() {
                $container.removeClass('loading-overlay');
            }
        });
    }

    // Desktop Tab Click
    $('.category-tab').on('click', function() {
        let categoryId = $(this).data('category-id');
        loadCategoryItems(categoryId, 'desktop');
    });

    // Mobile Accordion Toggle
    $('.category-accordion-btn').on('click', function() {
        if (!$(this).hasClass('collapsed')) {
            let categoryId = $(this).data('category-id');
            // Only load if not already loaded or to refresh
            if ($(`#mobile-slider-${categoryId}`).is(':empty')) {
                loadCategoryItems(categoryId, 'mobile');
            }
        }
    });

    // Handle Window Resize
    $(window).on('resize', function() {
        let nowDesktop = $(window).width() >= 768;
        if (nowDesktop !== isDesktop) {
            isDesktop = nowDesktop;
            location.reload(); // Simplest way to re-init all logic for different breakpoints
        }
    });

    // Initial load for desktop
    if (isDesktop) {
        initDesktopSlider();
    } else {
        // Initial load for mobile (first open accordion)
        let firstCategoryId = $('.category-accordion-btn').first().data('category-id');
        loadCategoryItems(firstCategoryId, 'mobile');
    }
});
