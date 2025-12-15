<!-- Menu Navigation starts -->
<nav>
    <div class="app-logo">
        <a class="logo d-inline-block" href="index.php">
            <img alt="#" src="../assets/images/logo/1.png">
        </a>

        <span class="bg-light-primary toggle-semi-nav d-flex-center">
                <i class="ti ti-chevron-right"></i>
            </span>

        <div class="d-flex align-items-center nav-profile p-3">
                <span class="h-45 w-45 d-flex-center b-r-10 position-relative bg-danger m-auto">
                    <img alt="avatar" class="img-fluid b-r-10" src="../assets/images/avatar/woman.jpg">
                    <span class="position-absolute top-0 end-0 p-1 bg-success border border-light rounded-circle"></span>
                </span>
            <div class="flex-grow-1 ps-2">
                <h6 class="text-primary mb-0"> Ninfa Monaldo</h6>
                <p class="text-muted f-s-12 mb-0">Web Developer</p>
            </div>


            <div class="dropdown profile-menu-dropdown">
                <a aria-expanded="false" data-bs-auto-close="true" data-bs-placement="top" data-bs-toggle="dropdown"
                   role="button">
                    <i class="ti ti-settings fs-5"></i>
                </a>
                <ul class="dropdown-menu">
                    <li class="dropdown-item">
                        <a class="f-w-500" href="./profile.php" target="_blank">
                            <i class="ph-duotone  ph-user-circle pe-1 f-s-20"></i> Profile Details
                        </a>
                    </li>
                    <li class="dropdown-item">
                        <a class="f-w-500" href="./setting.php" target="_blank">
                            <i class="ph-duotone  ph-gear pe-1 f-s-20"></i> Settings
                        </a>
                    </li>
                    <li class="dropdown-item">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <a class="f-w-500" href="#">
                                    <i class="ph-duotone  ph-detective pe-1 f-s-20"></i> Incognito
                                </a>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="form-check form-switch">
                                    <input class="form-check-input form-check-primary" id="incognitoSwitch"
                                           type="checkbox">
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown-item">
                        <a class="mb-0 text-secondary f-w-500" href="./sign_up.php" target="_blank">
                            <i class="ph-bold  ph-plus pe-1 f-s-20"></i> Add account
                        </a>
                    </li>

                    <li class="app-divider-v dotted py-1"></li>

                    <li class="dropdown-item">
                        <a class="mb-0 text-danger" href="./sign_in.php" target="_blank">
                            <i class="ph-duotone  ph-sign-out pe-1 f-s-20"></i> Log Out
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
    <div class="app-nav" id="app-simple-bar">
        <ul class="main-nav p-0 mt-2">
            <li class="menu-title">
                <span>Dashboard</span>
            </li>
            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#dashboard">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#home"></use>
                    </svg>
                    dashboard
                    <span class="badge bg-danger  badge-dashboard badge-notification ms-2">New</span>

                </a>
                <ul class="collapse" id="dashboard">
                    <li><a href="index.php">Ecommerce</a></li>
                    <li><a href="project_dashboard.php">Project</a></li>
                </ul>
            </li>
            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#apps">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#stack"></use>
                    </svg>
                    Apps
                </a>
                <ul class="collapse" id="apps">
                    <li><a href="calendar.php">Calender</a></li>
                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#Profile-page">
                            Profile
                        </a>
                        <ul class="collapse" id="Profile-page">
                            <li><a href="profile.php">Profile</a></li>
                            <li><a href="setting.php">Setting</a></li>
                        </ul>
                    </li>
                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#projects-page">
                            Projects Page
                        </a>
                        <ul class="collapse" id="projects-page">
                            <li><a href="project_app.php">projects</a></li>
                            <li><a href="project_details.php">projects Details</a></li>
                        </ul>
                    </li>
                    <li><a href="to_do.php">To-Do</a></li>
                    <li><a href="team.php">Team</a></li>
                    <li><a href="api.php">API</a></li>
                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#ticket-page">
                            Ticket
                        </a>
                        <ul class="collapse" id="ticket-page">
                            <li><a href="ticket.php">Ticket</a></li>
                            <li><a href="ticket_details.php">Ticket Details</a></li>
                        </ul>
                    </li>
                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#email-page">
                            Email Page
                        </a>
                        <ul class="collapse" id="email-page">
                            <li><a href="email.php"> Email</a></li>
                            <li><a href="read_email.php">Read Email</a></li>
                        </ul>
                    </li>
                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#e-shop">
                            E-shop
                        </a>
                        <ul class="collapse" id="e-shop">
                            <li><a href="cart.php">Cart</a></li>
                            <li><a href="product.php">Product</a></li>
                            <li><a href="add_product.php">Add Product</a></li>
                            <li><a href="product_details.php">Product-Details</a></li>
                            <li><a href="product_list.php">Product list</a></li>
                            <li><a href="orders.php">Orders</a></li>
                            <li><a href="orders_details.php">Orders Details</a></li>
                            <li><a href="orders_list.php">Orders List</a></li>
                            <li><a href="checkout.php">Check out</a></li>
                            <li><a href="wishlist.php">Wishlist</a></li>
                        </ul>
                    </li>
                    <li><a href="invoice.php">Invoice</a></li>
                    <li><a href="chat.php">Chat</a></li>
                    <li><a href="filemanager.php">File manager</a></li>
                    <li><a href="bookmark.php">Bookmark</a></li>
                    <li><a href="kanban_board.php">Kanban board</a></li>
                    <li><a href="timeline.php">Timeline</a></li>
                    <li><a href="faq.php">FAQS</a></li>
                    <li><a href="pricing.php">Pricing</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#blog-page">
                            Blog Page
                        </a>
                        <ul class="collapse" id="blog-page">
                            <li><a href="blog.php">Blog</a></li>
                            <li><a href="blog_read_more.php">Blog Details</a></li>
                            <li><a href="add_blog.php">Add Blog</a></li>

                        </ul>
                    </li>
                </ul>
            </li>
            <li class="no-sub">
                <a href="widget.php">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#squares"></use>
                    </svg>
                    Widgets
                </a>
            </li>

            <li class="menu-title"><span>Component</span></li>
            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#ui-kits">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#briefcase"></use>
                    </svg>
                    UI kits
                </a>
                <ul class="collapse" id="ui-kits">
                    <li><a href="cheatsheet.php">Cheatsheet</a></li>
                    <li><a href="alert.php">Alert</a></li>
                    <li><a href="badges.php">Badges</a></li>
                    <li><a href="buttons.php">Buttons</a></li>
                    <li><a href="cards.php">Cards</a></li>
                    <li><a href="dropdown.php">Dropdown</a></li>
                    <li><a href="grid.php">Grid</a></li>
                    <li><a href="avatar.php">avatar</a></li>
                    <li><a href="tabs.php">Tabs</a></li>
                    <li><a href="accordions.php">Accordions</a></li>
                    <li><a href="progress.php">Progress</a></li>
                    <li><a href="notifications.php">Notifications</a></li>
                    <li><a href="list.php">Lists</a></li>
                    <li><a href="helper_classes.php">Helper Classes</a></li>
                    <li><a href="background.php">Background</a></li>
                    <li><a href="divider.php">Divider</a></li>
                    <li><a href="ribbons.php">Ribbons</a></li>
                    <li><a href="editor.php">Editor </a></li>
                    <li><a href="collapse.php">Collapse</a></li>
                    <li><a href="footer-page.php">Footer</a></li>
                    <li><a href="shadow.php">Shadow</a></li>
                    <li><a href="wrapper.php">Wrapper</a></li>
                    <li><a href="bullet.php">Bullet</a></li>
                    <li><a href="placeholder.php">Placeholder</a></li>
                    <li><a href="alignment.php">Alignment Thing</a></li>
                </ul>
            </li>


            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#advance-ui">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#briefcase-advance"></use>
                    </svg>
                    Advance UI
                    <span class=" badge rounded-pill bg-warning badge-notification ms-2">
                12+
                <span class="visually-hidden">unread messages</span>
              </span>
                </a>
                <ul class="collapse" id="advance-ui">
                    <li><a href="modals.php">Modals</a></li>
                    <li><a href="offcanvas.php">Offcanvas Toggle</a></li>
                    <li><a href="sweetalert.php">Sweat Alert</a></li>
                    <li><a href="scrollbar.php">Scrollbar</a></li>
                    <li><a href="spinners.php">Spinners</a></li>
                    <li><a href="animation.php">Animation</a></li>
                    <li><a href="video_embed.php">Video Embed</a></li>
                    <li><a href="tour.php">Tour</a></li>
                    <li><a href="slick.php">Slider</a></li>
                    <li><a href="bootstrap_slider.php">Bootstrap Slider</a></li>
                    <li><a href="scrollpy.php">Scrollpy</a></li>
                    <li><a href="tooltips_popovers.php">Tooltip & Popovers</a></li>
                    <li><a href="ratings.php">Rating</a></li>
                    <li><a href="prismjs.php">Prismjs</a></li>
                    <li><a href="count_down.php">Count Down</a></li>
                    <li><a href="count_up.php"> Count up </a></li>
                    <li><a href="draggable.php">Draggable</a></li>
                    <li><a href="tree-view.php">Tree View</a></li>
                    <li><a href="block_ui.php">Block Ui </a></li>
                </ul>
            </li>
            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#icons">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#gift"></use>
                    </svg>
                    Icons
                </a>
                <ul class="collapse" id="icons">
                    <li><a href="fontawesome.php">Fontawesome</a></li>
                    <li><a href="flag_icons.php">Flag</a></li>
                    <li><a href="tabler_icons.php">Tabler</a></li>
                    <li><a href="weather_icon.php">Weather</a></li>
                    <li><a href="animated_icon.php">Animated</a></li>
                    <li><a href="iconoir_icon.php">Iconoir</a></li>
                    <li><a href="phosphor.php">Phosphor</a></li>
                </ul>
            </li>
            <li class="no-sub">
                <a href="misc.php">

                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#rectangle"></use>
                    </svg>
                    Misc
                </a>
            </li>
            <li class="menu-title"><span>Map & Charts </span></li>
            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#maps">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#location"></use>
                    </svg>
                    Map
                </a>
                <ul class="collapse" id="maps">
                    <li><a href="google-map.php">Google Maps</a></li>
                    <li><a href="leaflet-map.php">Leaflet map</a></li>
                </ul>
            </li>
            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#chart">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#chart"></use>
                    </svg>
                    Chart
                </a>
                <ul class="collapse" id="chart">
                    <li><a href="chart_js.php">Chart js</a></li>


                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#apexcharts-page">
                            Apexcharts
                        </a>
                        <ul class="collapse" id="apexcharts-page">
                            <li><a href="line.php">Line</a></li>
                            <li><a href="area_charts.php">Area</a></li>
                            <li><a href="column.php">Column</a></li>
                            <li><a href="bar.php">Bar</a></li>
                            <li><a href="mixed.php">Mixed</a></li>
                            <li><a href="timeline_range_charts.php">Timeline & Range-Bars</a></li>
                            <li><a href="candlestick_charts.php">Candlestick</a></li>
                            <li><a href="boxplot.php">Boxplot</a></li>
                            <li><a href="bubble.php">Bubble</a></li>
                            <li><a href="scatter.php">Scatter</a></li>
                            <li><a href="heatmap.php">Heatmap</a></li>
                            <li><a href="treemap.php">Treemap</a></li>
                            <li><a href="pie_charts.php">Pie</a></li>
                            <li><a href="radial_bar.php">Radial bar</a></li>
                            <li><a href="radar_chart.php">Radar</a></li>
                        </ul>
                    </li>
                </ul>
            </li>

            <li class="menu-title"><span>Table & forms </span></li>

            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#table">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#table"></use>
                    </svg>
                    Table
                </a>
                <ul class="collapse" id="table">
                    <li><a href="basic_table.php">BasicTable</a></li>
                    <li><a href="data_table.php">Data Table</a></li>
                    <li><a href="list_table.php">List Js</a></li>
                    <li><a href="advance_table.php">Advance Table</a></li>
                </ul>
            </li>


            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#forms">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#wallet"></use>
                    </svg>
                    Forms elements
                </a>
                <ul class="collapse" id="forms">
                    <li><a href="form_validation.php">Form Validation</a></li>
                    <li><a href="base_inputs.php">Base Input</a></li>
                    <li><a href="checkbox_radio.php">Checkbox & Radio</a></li>
                    <li><a href="input_groups.php">Input Groups</a></li>
                    <li><a href="input_masks.php">Input Masks</a></li>
                    <li><a href="floating_labels.php">Floating Labels</a></li>
                    <li><a href="date_picker.php">Datetimepicker</a></li>
                    <li><a href="touch_spin.php">Touch spin</a></li>
                    <li><a href="select.php">Select2</a></li>
                    <li><a href="switch.php">Switch</a></li>
                    <li><a href="range_slider.php">Range Slider</a></li>
                    <li><a href="typeahead.php">Typeahead</a></li>
                    <li><a href="textarea.php">Textarea</a></li>
                    <li><a href="clipboard.php">Clipboard</a></li>
                    <li><a href="file_upload.php">File Upload</a></li>
                    <li><a href="dual_list_boxes.php">Dual List Boxes</a></li>
                    <li><a href="default_forms.php">Default Forms</a></li>
                </ul>
            </li>

            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#ready_to_use">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#newspaper"></use>
                    </svg>
                    Ready to use
                    <span class="badge text-bg-success badge-notification ms-2">2</span>
                </a>
                <ul class="collapse" id="ready_to_use">
                    <li><a href="form_wizards.php">Form wizards</a></li>
                    <li><a href="form_wizard_1.php">Form wizards 1</a></li>
                    <li><a href="form_wizard_2.php">Form wizards 2</a></li>
                    <li><a href="ready_to_use_form.php">Ready To Use Form</a></li>
                    <li><a href="ready_to_use_table.php">Ready To Use Tables</a></li>
                </ul>
            </li>

            <li class="menu-title"><span>Pages</span></li>

            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#auth_pages">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#window"></use>
                    </svg>
                    Auth Pages
                </a>
                <ul class="collapse" id="auth_pages">
                    <li><a href="sign_in.php">Sign In</a></li>
                    <li><a href="sign_in_1.php">Sign In with Bg-image</a></li>
                    <li><a href="sign_up.php">Sign Up</a></li>
                    <li><a href="sign_up_1.php">Sign Up with Bg-image</a></li>
                    <li><a href="password_reset.php">Password Reset</a></li>
                    <li><a href="password_reset_1.php">Password Reset with Bg-image</a></li>
                    <li><a href="password_create.php">Password Create</a></li>
                    <li><a href="password_create_1.php">Password Create with Bg-image</a></li>
                    <li><a href="lock_screen.php">Lock Screen</a></li>
                    <li><a href="lock_screen_1.php">Lock Screen with Bg-image</a></li>
                    <li><a href="two_step_verification.php">Two-Step Verification</a></li>
                    <li><a href="two_step_verification_1.php">Two-Step Verification with Bg-image</a></li>
                </ul>
            </li>
            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#error_pages">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#exclamation-circle"></use>
                    </svg>
                    Error Pages
                </a>
                <ul class="collapse" id="error_pages">
                    <li><a href="error_400.php">Bad Request </a></li>
                    <li><a href="error_403.php">Forbidden </a></li>
                    <li><a href="error_404.php">Not Found</a></li>
                    <li><a href="error_500.php">Internal Server</a></li>
                    <li><a href="error_503.php">Service Unavailable</a></li>
                </ul>
            </li>

            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#other_pages">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#document"></use>
                    </svg>
                    Other Pages
                </a>
                <ul class="collapse" id="other_pages">
                    <li><a href="blank.php">Blank</a></li>
                    <li><a href="maintenance.php">Maintenance</a></li>
                    <li><a href="landing.php">Landing Page</a></li>
                    <li><a href="coming_soon.php">Coming Soon</a></li>
                    <li><a href="sitemap.php">Sitemap</a></li>
                    <li><a href="privacy_policy.php">Privacy Policy</a></li>
                    <li><a href="terms_condition.php">Terms &amp; Condition</a></li>
                </ul>
            </li>

            <li class="menu-title"><span>Others</span></li>

            <li>
                <a aria-expanded="false" data-bs-toggle="collapse" href="#level">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#arrow-down"></use>
                    </svg>
                    2 level
                </a>
                <ul class="collapse" id="level">
                    <li><a href="#">Blank</a></li>
                    <li class="another-level">
                        <a aria-expanded="false" data-bs-toggle="collapse" href="#level2">
                            Another level
                        </a>
                        <ul class="collapse" id="level2">
                            <li><a href="blank.php">Blank</a></li>
                        </ul>
                    </li>

                </ul>
            </li>
            <li class="no-sub">
                <a href="https://phpstack-1384472-5121645.cloudwaysapps.com/document/php/ki-admin/index.html">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#document-text"></use>
                    </svg>
                    Document
                </a>
            </li>

            <li class="no-sub">
                <a href="mailto:teqlathemes@gmail.com">
                    <svg stroke="currentColor" stroke-width="1.5">
                        <use xlink:href="../assets/svg/_sprite.svg#chat-bubble"></use>
                    </svg>
                    Support
                </a>
            </li>


        </ul>
    </div>

    <div class="menu-navs">
        <span class="menu-previous"><i class="ti ti-chevron-left"></i></span>
        <span class="menu-next"><i class="ti ti-chevron-right"></i></span>
    </div>

</nav>