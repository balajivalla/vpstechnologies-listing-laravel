<x-frontend>
    <style>
        body{background:var(--grdnt_bg_blue_100);}
        .src_rslt_card {border-radius: 14px; border: 1px solid #eef0f4;}
        /* Image */
        .src_rslt_card .profile_img {width: 100px;height: 100px;}
        .src_rslt_card .profile_img img {width: 100%;height: 100%; object-fit: cover;}
        /* Verified badge */
        .verified_badge {top: -6px; right: -6px; width: 22px; height: 22px;}
        /* Rating */
        .rating_badge {background: linear-gradient(to right, var(--color_amber_50), var(--color_amber_100));padding: 4px 8px;border-radius: 6px;}
        .rating_badge i{color:#e3c10a}
        /* Category */
        .category_badge { background: var(--prfe_prmy_btn_bg);padding: 3px 10px; border-radius: 20px;}
        .src_rslt_card:hover{border-radius:13px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);}
        .src_rslt_card .profile_img img{border-radius:13px}
        /* ONE BAR */
        .slider-bar {position: relative;height: 10px;background: #0b132b;border-radius: 999px;}
        /* Overlapping sliders */
        .slider-bar input[type="range"] {position: absolute; top: 50%; transform: translateY(-50%); width: 100%; height: 10px; background: transparent; pointer-events: none; -webkit-appearance: none;}
        /* Draggable circles */
        .slider-bar input[type="range"]::-webkit-slider-thumb {-webkit-appearance: none;pointer-events: all; width: 22px; height: 22px; background: #fff;border: 2px solid #0b132b; border-radius: 50%;  cursor: pointer;}
        .slider-bar input[type="range"]::-moz-range-thumb {pointer-events: all;width: 22px;height: 22px; background: #fff; border: 2px solid #0b132b; border-radius: 50%;cursor: pointer;}
        .srch_fltr_form .form-control{min-height:40px}
        .specialities .tag{border: 1px solid var(--form_input_border); border-radius:var(--brde_rds_50); font-size:var(--font_size_2xsm);padding: 2px 12px; font-weight: 600; color: #000; cursor: default;}
        .specialities .tag:hover{background:var(--blue_50)}
        .search_filter_card {overflow: hidden; max-height: 0;opacity: 0; transform: translateY(-10px); transition: max-height 0.5s ease, opacity 0.5s ease, transform 0.5s ease;}
        .search_filter_btn{padding: 8px 16px; border: 1px solid var(--form_input_border);border-radius: 10px;background: #fbfbfb;}
        .search_filter_btn:hover{background: var(--blue_50);color: var(--primary_anchor_hover);}
        /* when visible */
        .search_filter_card.active {max-height: 1000px; opacity: 1;transform: translateY(0); padding-top: 1.5rem; padding-bottom: 1.5rem;}
        .vndrs_rslt {max-height: 400px !important;overflow-y: auto !important;scrollbar-color: grey #fff  !important;}
        .map_view_btn{bottom: 10px;right: 15px;box-shadow: 0px 1px 7px 0px rgba(0, 0, 0, .3);}
    </style>
    <!-- BreadCrumb start -->
    <section class="container-fluid py-3 bg-white">
        <div class="cstm_container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex d-md-none flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <a href="#" class="anchor_primary"><i class="bi bi-arrow-left pe-2"></i>Back</a>
                            <div><a href="#" class="search_filter_btn fw-bold" id="toggleFilters2"><i class="bi bi-funnel pe-2"></i>Filters</a></div>
                        </div>
                    </div>

                    <div class="d-none d-md-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="#" class="anchor_primary"><i class="bi bi-arrow-left pe-2"></i>Back to Home</a>
                            <div class="ms-3">
                                <h5 class="mb-0">Search Results</h5>
                                <p class="text_muted mb-0"><span>10 </span> Professionals Found</p>
                            </div>
                        </div>
                        <div><a href="#" class="search_filter_btn fw-bold" id="toggleFilters"><i class="bi bi-funnel pe-2"></i>Filters</a></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cstm_container search_filter_card" id="filterCard">
            <form action="" method="post" class="srch_fltr_form">
                <div class="row align-items-end">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <div class="price-range">
                            <label class="mb-2 d-block">Price Range</label>

                            <div class="slider-bar">
                                <input type="range" id="min" min="0" max="85000" value="0" step="1000">
                                <input type="range" id="max" min="0" max="85000" value="85000" step="1000">
                            </div>

                            <div class="price-labels d-flex justify-content-between mt-2 text_muted fs_sm">
                                <span>₹0</span>
                                <span>₹85,000+</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <div>
                            <label for="" class="form-label mb-0">Minimum Rating</label>
                            <select name="cars" id="cars" class="form-control rating_slct">
                                <option value="star_1">Any Rating</option>
                                <option value="star_2">4.0+ stars</option>
                                <option value="star_3">4.1+ stars</option>
                                <option value="star_4">4.3+ stars</option>
                                <option value="star_5">4.5+ stars</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <label for="" class="form-label mb-0">Verification</label>
                        <div class="form-check mb-0 form-control">
                            <input class="form-check-input ms-0 mb-0" type="checkbox" value="" id="flexCheckDefault">
                            <label class="form-check-label ps-2" for="flexCheckDefault">
                                Verified Only
                            </label>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-md-0 mb-3">
                        <div ><button class="btn search_filter_btn w-100">Clear all Filters</button></div>
                    </div>
                </div>
            </form>
            <!-- Trending tags -->
            <div class="text-muted specialities pt-4">
                <h6 class="mb-2">Specialities</h6>

                <div class="d-flex flex-wrap gap-2">
                    <span class="tag">Wedding Photography</span>
                    <span class="tag">Portrait Studio</span>
                    <span class="tag">Video Editing</span>
                    <span class="tag">Album Design</span>
                    <span class="tag">Wedding Photography</span>
                    <span class="tag">Portrait Studio</span>
                    <span class="tag">Video Editing</span>
                    <span class="tag">Album Design</span>
                    <span class="tag">Portrait Studio</span>
                    <span class="tag">Video Editing</span>
                </div>
            </div>
        </div>
    </section>
    <!-- BreadCrumb end -->

    <main>
        <section class="container-fluid  py-5">
            <div class="cstm_container">
                <div class="row">
                    <div class="col-xl-6 vndrs_rslt">
                        <div class="src_rslt_card d-flex flex-wrap p_1 brdr_rds_1 brdr_static bg-white mb-3">
                            <!-- Image -->
                            <div class="profile_img me-3 position-relative">
                                <img src="{{ asset('images/front_end/vendor_profile_img.jpg') }}"  alt="Logo" class="img-fluid">
                                <span class="verified_badge d-flex align-items-center justify-content-center position-absolute bg_primary text-white fs_2xsm brdr_rds_50"><i class="bi bi-star-fill"></i></span>
                            </div>
                            <!-- Info -->
                            <div class="flex-grow-1">
                                <h5 class="mb-1 text-dark">Emma Rodriguez</h5>
                                <p class="mb-1 text-muted small">
                                    <i class="bi bi-geo-alt"></i> New York, USA
                                </p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <p class="rating_badge text-dark font_size_2xsm mb-0">
                                        <i class="bi bi-star-fill"></i> 4.9
                                    </p>
                                    <p class="text-muted small mb-0">(127 reviews)</p>
                                </div>
                                <span class="category_badge fs_2xsm fw-bold d-inline-block text-white">Wedding Photography</span>
                            </div>

                            <!-- Price -->
                            <div class="text-end ms-3">
                                <h5 class="mb-0 fs_2lg fw-normal">₹41,000</h5>
                                <span class="text-muted fs_2xsm">per session</span>
                            </div>

                        </div>
                        <div class="src_rslt_card d-flex flex-wrap p_1 brdr_rds_1 brdr_static bg-white mb-3">
                            <!-- Image -->
                            <div class="profile_img me-3 position-relative ">
                                <img src="{{ asset('images/front_end/vendor_profile_img.jpg') }}"  alt="Logo" class="img-fluid">
                                <span class="verified_badge d-flex align-items-center justify-content-center position-absolute bg_primary text-white fs_2xsm brdr_rds_50"><i class="bi bi-star-fill"></i></span>
                            </div>
                            <!-- Info -->
                            <div class="flex-grow-1">
                                <h5 class="mb-1 text-dark">Emma Rodriguez</h5>
                                <p class="mb-1 text-muted small">
                                    <i class="bi bi-geo-alt"></i> New York, USA
                                </p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <p class="rating_badge text-dark font_size_2xsm mb-0">
                                        <i class="bi bi-star-fill"></i> 4.9
                                    </p>
                                    <p class="text-muted small mb-0">(127 reviews)</p>
                                </div>
                                <span class="category_badge fs_2xsm fw-bold d-inline-block text-white">Wedding Photography</span>
                            </div>

                            <!-- Price -->
                            <div class="text-end ms-3">
                                <h5 class="mb-0 fs_2lg fw-normal">₹41,000</h5>
                                <span class="text-muted fs_2xsm">per session</span>
                            </div>

                        </div>
                        <div class="src_rslt_card d-flex flex-wrap p_1 brdr_rds_1 brdr_static bg-white mb-3">
                            <!-- Image -->
                            <div class="profile_img me-3 position-relative ">
                                <img src="{{ asset('images/front_end/vendor_profile_img.jpg') }}"  alt="Logo" class="img-fluid">
                                <span class="verified_badge d-flex align-items-center justify-content-center position-absolute bg_primary text-white fs_2xsm brdr_rds_50"><i class="bi bi-star-fill"></i></span>
                            </div>
                            <!-- Info -->
                            <div class="flex-grow-1">
                                <h5 class="mb-1 text-dark">Emma Rodriguez</h5>
                                <p class="mb-1 text-muted small">
                                    <i class="bi bi-geo-alt"></i> New York, USA
                                </p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <p class="rating_badge text-dark font_size_2xsm mb-0">
                                        <i class="bi bi-star-fill"></i> 4.9
                                    </p>
                                    <p class="text-muted small mb-0">(127 reviews)</p>
                                </div>
                                <span class="category_badge fs_2xsm fw-bold d-inline-block text-white">Wedding Photography</span>
                            </div>

                            <!-- Price -->
                            <div class="text-end ms-3">
                                <h5 class="mb-0 fs_2lg fw-normal">₹41,000</h5>
                                <span class="text-muted fs_2xsm">per session</span>
                            </div>

                        </div>
                        <div class="src_rslt_card d-flex flex-wrap p_1 brdr_rds_1 brdr_static bg-white mb-3">
                            <!-- Image -->
                            <div class="profile_img me-3 position-relative ">
                                <img src="{{ asset('images/front_end/vendor_profile_img.jpg') }}"  alt="Logo" class="img-fluid">
                                <span class="verified_badge d-flex align-items-center justify-content-center position-absolute bg_primary text-white fs_2xsm brdr_rds_50"><i class="bi bi-star-fill"></i></span>
                            </div>
                            <!-- Info -->
                            <div class="flex-grow-1">
                                <h5 class="mb-1 text-dark">Emma Rodriguez</h5>
                                <p class="mb-1 text-muted small">
                                    <i class="bi bi-geo-alt"></i> New York, USA
                                </p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <p class="rating_badge text-dark font_size_2xsm mb-0">
                                        <i class="bi bi-star-fill"></i> 4.9
                                    </p>
                                    <p class="text-muted small mb-0">(127 reviews)</p>
                                </div>
                                <span class="category_badge fs_2xsm fw-bold d-inline-block text-white">Wedding Photography</span>
                            </div>

                            <!-- Price -->
                            <div class="text-end ms-3">
                                <h5 class="mb-0 fs_2lg fw-normal">₹41,000</h5>
                                <span class="text-muted fs_2xsm">per session</span>
                            </div>

                        </div>
                        
                    </div>

                    <div class="col-xl-6 mt-lg-0 mt-4">
                        <div class="map-container p_2 brdr_rds_1 position-relative" style="height: 400px; overflow: hidden;background:var(--blue_200)">
                            <iframe class="brdr_rds_1"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24176.123456!2d-74.005974!3d40.712776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x123456789abcdef!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sin!4v1690000000000!5m2!1sen!2sin"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                            <button class="map_view_btn brdr_rds_50 bg-white py-1 px-3 position-absolute">Interactive Map View</button>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>



    <script>
  const toggleBtn = document.getElementById("toggleFilters");
  const toggleBtn2 = document.getElementById("toggleFilters2");
  const filterCard = document.getElementById("filterCard");

  toggleBtn.addEventListener("click", function (e) {
    e.preventDefault();
    filterCard.classList.toggle("active");
  });
  toggleBtn2.addEventListener("click", function (e) {
    e.preventDefault();
    filterCard.classList.toggle("active");
  });
</script>

</x-frontend>