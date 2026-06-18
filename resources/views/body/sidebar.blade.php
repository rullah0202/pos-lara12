<!-- Left Sidebar Menu -->
<div class="left-side-menu">
    <div class="h-100" data-simplebar>
        
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <ul id="side-menu">

                <li class="menu-title">Navigation</li>

                <!-- Dashboard -->
                <li>
                    <a href="{{ route('dashboard') }}">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span> Dashboards </span>
                    </a>
                </li>

                <!-- POS Menu -->
                @if(Auth::user()->can('pos.menu'))
                    <li>
                        <a href="{{ route('pos') }}">
                            <span class="badge bg-pink float-end">Hot</span>
                            <i class="mdi mdi-calculator-variant-outline"></i>
                            <span> POS </span>
                        </a>
                    </li>
                @endif

                <li class="menu-title mt-2">Apps</li>

                <!-- Customer Management -->
                @if(Auth::user()->can('customer.menu'))
                    <li>
                        <a href="#sidebarCrm" data-bs-toggle="collapse">
                            <i class="mdi mdi-account-multiple-outline"></i>
                            <span> Customer Manage </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarCrm">
                            <ul class="nav-second-level">
                                @if(Auth::user()->can('customer.all'))
                                    <li>
                                        <a href="{{ route('all.customer') }}">All Customer</a>
                                    </li>
                                @endif
                                @if(Auth::user()->can('customer.add'))
                                    <li>
                                        <a href="{{ route('add.customer') }}">Add Customer</a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Supplier Management -->
                @if(Auth::user()->can('supplier.menu'))
                    <li>
                        <a href="#sidebarSupplier" data-bs-toggle="collapse">
                            <i class="mdi mdi-truck-delivery-outline"></i>
                            <span> Supplier Manage </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarSupplier">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('all.supplier') }}">All Supplier</a>
                                </li>
                                <li>
                                    <a href="{{ route('add.supplier') }}">Add Supplier</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Category Management -->
                @if(Auth::user()->can('category.menu'))
                    <li>
                        <a href="#category" data-bs-toggle="collapse">
                            <i class="mdi mdi-shape-outline"></i>
                            <span> Category </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="category">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('all.category') }}">All Category </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Product Management -->
                @if(Auth::user()->can('product.menu'))
                    <li>
                        <a href="#product" data-bs-toggle="collapse">
                            <i class="mdi mdi-package-variant-closed"></i>
                            <span> Products </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="product">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('all.product') }}">All Product </a>
                                </li>
                                <li>
                                    <a href="{{ route('add.product') }}">Add Product </a>
                                </li>
                                <li>
                                    <a href="{{ route('import.product') }}">Import Product </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Orders Management -->
                @if(Auth::user()->can('orders.menu'))
                    <li>
                        <a href="#orders" data-bs-toggle="collapse">
                            <i class="mdi mdi-cart-outline"></i>
                            <span> Orders </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="orders">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('pending.order') }}">Pending Orders </a>
                                </li>
                                <li>
                                    <a href="{{ route('complete.order') }}">Complete Orders </a>
                                </li>
                                <li>
                                    <a href="{{ route('pending.due') }}">Pending Due </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Stock Management -->
                @if(Auth::user()->can('stock.menu'))
                    <li>
                        <a href="#stock" data-bs-toggle="collapse">
                            <i class="mdi mdi-store-outline"></i>
                            <span> Stock Manage </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="stock">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('stock.manage') }}">Stock </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Roles & Permissions -->
                @if(Auth::user()->can('roles.menu'))
                    <li>
                        <a href="#permission" data-bs-toggle="collapse">
                            <i class="mdi mdi-shield-account-outline"></i>
                            <span> Roles And Permission </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="permission">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('all.permission') }}">All Permission </a>
                                </li>
                                <li>
                                    <a href="{{ route('all.roles') }}">All Roles </a>
                                </li>
                                <li>
                                    <a href="{{ route('add.roles.permission') }}">Roles in Permission </a>
                                </li>
                                <li>
                                    <a href="{{ route('all.roles.permission') }}">All Roles in Permission </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                <!-- Admin Settings -->
                @if(Auth::user()->can('admin.menu'))
                    <li>
                        <a href="#admin" data-bs-toggle="collapse">
                            <i class="mdi mdi-account-cog-outline"></i>
                            <span> Setting Admin User </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="admin">
                            <ul class="nav-second-level">
                                <li>
                                    <a href="{{ route('all.admin') }}">All Admin </a>
                                </li>
                                <li>
                                    <a href="{{ route('add.admin') }}">Add Admin </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

            </ul>
        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>
    </div>
</div>
