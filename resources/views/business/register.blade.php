<x-guest-layout>
    <!--<div class="max-w-5xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-8">
        <h2 class="text-2xl font-semibold mb-6 text-gray-700">Business Registration</h2>

        <form method="POST" action="{{ route('business.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- CATEGORY SELECTION --}}
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700">Select Business Category <span class="text-red-500">*</span></label>
                <select name="category_id" id="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ ucfirst($category->name) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>-->

            <!--{{-- PERSONAL DETAILS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    !--<h3 class="font-semibold mb-3 text-gray-700 border-b pb-1">Personal Details</h3>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">First Name <span class="text-red-500">*</span></label>
                        <input type="text" name="first_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Last Name</label>
                        <input type="text" name="last_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Email Address</label>
                        !--<input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">--
                        <input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        value="{{ $verified_email ?? '' }}" {{ $verified_email ? 'readonly' : '' }}>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>--

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                        !--<input type="text" name="phone" id="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">--
                        <input type="text" name="phone" id="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        value="{{ $verified_phone ?? '' }}" {{ $verified_phone ? 'readonly' : '' }}>
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700">Re-enter Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>--
                </div>-->

                <!--{{-- IMAGE UPLOAD --}}
                <div>
                    <h3 class="font-semibold mb-3 text-gray-700 border-b pb-1">Profile Image</h3>
                    <div class="flex flex-col items-center">
                        <input type="file" name="profile_image" id="profile_image" accept="image/*" class="hidden" onchange="previewImage(event)">
                        <label for="profile_image" class="cursor-pointer bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Upload Image</label>

                        <div class="mt-4 w-40 h-40 border rounded-md overflow-hidden bg-gray-100">
                            <img id="preview" class="object-cover w-full h-full hidden" alt="Preview">
                            <span id="noImage" class="flex items-center justify-center h-full text-gray-400 text-sm">No Image</span>
                        </div>
                    </div>
                </div>
            </div>-->

            <!--{{-- ADDRESS DETAILS --}}
            <div>
                !--<h3 class="font-semibold mb-3 text-gray-700 border-b pb-1">Address Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Address Line 1 <span class="text-red-500">*</span></label>
                        <input type="text" name="address_line1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Address Line 2</label>
                        <input type="text" name="address_line2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Area <span class="text-red-500">*</span></label>
                        <input type="text" name="area" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">City <span class="text-red-500">*</span></label>
                        <input type="text" name="city" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">State <span class="text-red-500">*</span></label>
                        <input type="text" name="state" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                </div>--
            </div>

            {{-- SOCIAL HANDLES --}}
            <div>
                <h3 class="font-semibold mb-3 text-gray-700 border-b pb-1">Social Handles</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Facebook</label>
                        <input type="url" name="facebook" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Instagram <span class="text-red-500">*</span></label>
                        <input type="url" name="instagram" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Twitter</label>
                        <input type="url" name="twitter" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">LinkedIn</label>
                        <input type="url" name="linkedin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                </div>
            </div>-->

            <!--{{-- SUBMIT --}}
            <div class="text-right">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">Register Business</button>
            </div>
        </form>
    </div>-->

    <section class="container-fluid min-vh-100 d-flex justify-content-center align-items-center pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center photorido_auth_card overflow-hidden">
                <div class="col-xl-4 auth_card_left_sec text-center">
                    <!--<img src="assets/img/navigation_assets/photorido_logo_img.svg" width="123" class="img-fluid pb-4" alt="Logo of Photorido">-->
                    <div class="d-flex justify-content-center">
                        <a href="/">
                            <x-application-logo width="123" class="img-fluid pb-4" />
                        </a>
                    </div>
            
                    <h5 class="fs-4 fw-bold pb-3">A dynamic platform connecting creative professionals with customers worldwide</h5>
                    <p>Whether you specialize in photography, video production, or album design, Photorido helps you reach a broader audience and grow your business effortlessly.</p>
                </div>
                <div class="col-xl-8 p-0 bg-white">
                    <div class="auth_card_right_sec">
                        <h1 class="fw-bold pb-2">Register as a Provider</h1>
                        <form method="POST" id="provider_form" action="{{ route('business.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div>
                                        <label for="category" class="form-label mb-0">Select Business Category <span class="text-red-500">*</span></label>
                                        <select name="category_id" id="category" class="form-select" required>
                                            <option value="">-- Select Category --</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ ucfirst($category->name) }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                                    </div>
                                    <!--<div>
                                        <label for="category" class="form-label mb-0">Select Category</label>
                                        <select id="category" name="category" class="form-select" required>
                                            <option value="" selected disabled>Select</option>
                                            <option value="cagegory-1">Category-1</option>
                                            <option value="cagegory-2">Category-2</option>
                                            <option value="cagegory-3">Category-3</option>
                                        </select>
                                    </div>-->
                                </div>
                            </div>
                        
                            <!--<div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="dropdown w-100 position-relative">
                                        <label for="userName" class="form-label mb-0 pb-1">Select Category</label>
                                        <button class="btn dropdown-toggle w-100 d-flex justify-content-between align-items-center" id="userName" type="button" id="dropdownMenuButton1"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <span>Select</span>
                                            <span class="dropdown-toggle-icon"></span>
                                        </button>
                                        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton1">
                                            <li><a class="dropdown-item" href="#">Action</a></li>
                                            <li><a class="dropdown-item" href="#">Another action</a></li>
                                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>-->
                            <div class="row">
                                <h5 class="sec_heading"><b>Personal Details</b></h5>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    
                                    <div>
                                        <label class="form-label mb-0">First Name <span class="text-red-500">*</span></label>
                                        <input type="text" name="first_name" class="form-control" id="firstName" placeholder="First name" required>
                                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                                    </div>
                                    <!--<div>
                                        <label for="firstName" class="form-label mb-0">First name</label>
                                        <input type="text" class="form-control" id="firstName" placeholder="First name">
                                    </div>-->
                                    <div>
                                        <label for="lastName" class="form-label mb-0">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" id="lastName" placeholder="Last name">
                                    </div>

                                    <!--<div>
                                        <label for="lastName" class="form-label mb-0">Last name</label>
                                        <input type="text" class="form-control" id="lastName" placeholder="Last name">
                                    </div>-->

                                    <div>
                                        <label for="emailAddress" class="form-label mb-0">Email Address</label>
                                        <!--<input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">-->
                                        <input type="email" name="email" id="email" class="form-control" id="emailAddress" placeholder="Email"
                                        value="{{ $verified_email ?? '' }}" {{ $verified_email ? 'readonly' : '' }}>
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    <!--<div>
                                        <label for="emailAddress" class="form-label mb-0">Email address</label>
                                        <input type="text" class="form-control" id="emailAddress" placeholder="Email">
                                    </div>-->

                                    <div class="mb-3">
                                        <label for="phone" class="form-label mb-0">Phone</label>
                                        <!--<input type="text" name="phone" id="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">-->
                                        <input type="text" name="phone" id="phone" class="form-control"
                                        value="{{ $verified_phone ?? '' }}" {{ $verified_phone ? 'readonly' : '' }}>
                                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                    </div>
                                    <!--<div>
                                        <label for="whatsApp" class="form-label mb-0">Contact / WhatsApp</label>
                                        <input type="tel" class="form-control" id="whatsApp" placeholder="Contact">
                                    </div>-->
                                    <div class="mb-3">
                                        <label for="password" class="form-label mb-0">Password <span class="text-red-500">*</span></label>
                                        <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                                    </div>

                                    <!--<div>
                                        <label for="password" class="form-label mb-0">Password</label>
                                        <input type="password" class="form-control" id="password" placeholder="Password">
                                    </div>-->
                                    

                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 d-flex flex-column">


                                    
                                    
                                            <div>
                                                <h3 class="font-semibold mb-3 text-gray-700 border-b pb-1">Profile Image</h3>
                                                <div class="flex flex-col items-center">
                                                    <input type="file" name="profile_image" id="profile_image" accept="image/*" class="hidden" onchange="previewImage(event)">
                                                    <label for="profile_image" class="cursor-pointer bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Upload Image</label>

                                                    <div class="mt-4 register_profile_img border rounded-md overflow-hidden bg-gray-100">
                                                        <img id="preview" class="object-cover w-full h-full hidden" alt="Preview">
                                                        <span id="noImage" class="flex items-center justify-center h-full text-gray-400 text-sm">No Image</span>
                                                    </div>
                                                </div>
                                            </div>
                                    <!--<div class="flex flex-col items-center ">
                                        <label for="businessContact" class="form-label mb-0">Profile Image</label>
                                        <input class="form-control" type="file" name="profile_image" id="profile_image"  accept="image/*" onchange="previewImage(event)">

                                        !-- Image preview area --
                                        <div class="mt-4 w-40 h-40 border rounded-md overflow-hidden bg-gray-100">
                                            <img id="preview" class="object-cover w-full h-full hidden" alt="Preview" />
                                            <span id="noImage" class="flex items-center justify-center h-full text-gray-400 text-sm" >
                                            No Image
                                            </span>
                                        </div>
                                    </div>-->
                                    
                                    <div class="mt-auto pt-4">
                                        <label for="confirmPassword" class="form-label mb-0">Re-enter Password <span class="text-red-500">*</span></label>
                                        <input type="password" name="password_confirmation" class="form-control" id="confirmPassword" placeholder="Password" required>
                                    </div>
                                    <!--<div>
                                        <label for="confirmPassword" class="form-label mb-0">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirmPassword" placeholder="Password">
                                    </div>-->
                                </div>

                                <h5 class="sec_heading"><b>Address Details</b></h5>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    
                                    <div>
                                        <label for="address1" class="form-label mb-0">Address Line 01 <span class="text-red-500">*</span></label>
                                        <input type="text" name="address_line1" class="form-control" id="address1" placeholder="Address" required>
                                    </div>
                                    <!--<div>
                                        <label for="address1" class="form-label mb-0">Address Line 01</label>
                                        <input type="text" class="form-control" id="address1" placeholder="Address">
                                    </div>-->
                                    <div>
                                        <label for="area" class="form-label mb-0">Area <span class="text-red-500">*</span></label>
                                        <input type="text" name="area" class="form-control" id="area" placeholder="Your area" required>
                                    </div>
                                    <!--<div>
                                        <label for="area" class="form-label mb-0">Area</label>
                                        <input type="text" class="form-control" id="area" placeholder="Your area">
                                    </div>-->
                                    <div>
                                        <label for="city" class="form-label mb-0">City <span class="text-red-500">*</span></label>
                                        <input type="text" name="city" class="form-control" id="city" placeholder="eg:Hyderabad" required>
                                    </div>
                                    <!--<div>
                                        <label for="city" class="form-label mb-0">City</label>
                                        <input type="text" class="form-control" id="city" placeholder="eg:Hyderabad">
                                    </div>-->
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 d-flex flex-column">
                                    <div>
                                        <label for="address2" class="form-label mb-0">Address Line 02</label>
                                        <input type="text" name="address_line2" class="form-control" id="address2" placeholder="Address">
                                    </div>
                                    <!--<div>
                                        <label for="address2" class="form-label mb-0">Address Line 02</label>
                                        <input type="text" class="form-control" id="address2" placeholder="Address">
                                    </div>-->
                                    <div>
                                        <label for="landmark" class="form-label mb-0">Land Mark</label>
                                        <input type="text" class="form-control" id="landmark" placeholder="Any near by land Mark">
                                    </div>
                                    <div>
                                        <label for="state" class="form-label mb-0">State <span class="text-red-500">*</span></label>
                                        <input type="text" name="state" class="form-control" id="state" placeholder="State" required>
                                    </div>
                                    <!--<div>
                                        <label for="state" class="form-label mb-0">State</label>
                                        <input type="text" class="form-control" id="state" placeholder="State">
                                    </div>-->
                                </div>

                                <h5 class="sec_heading"><b>Social Details</b></h5>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    
                                    
                                    <div>
                                        <label for="facebook" class="form-label mb-0">Facebook</label>
                                        <input type="url" name="facebook" class="form-control" id="facebook" placeholder="eg:Facebook.com/xyz">
                                    </div>
                                    <!--<div>
                                        <label for="facebook" class="form-label mb-0">Facebook</label>
                                        <input type="url" class="form-control" id="facebook" placeholder="eg:Facebook.com/xyz">
                                    </div>-->
                                    <div>
                                        <label for="twitter" class="form-label mb-0">Twitter</label>
                                        <input type="url" name="twitter" class="form-control" id="twitter" placeholder="eg:x.com/xyz">
                                    </div>
                                    <!--<div>
                                        <label for="twitter" class="form-label mb-0">Twitter</label>
                                        <input type="url" class="form-control" id="twitter" placeholder="eg:x.com/xyz">
                                    </div>-->
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div>
                                        <label for="instagram" class="form-label mb-0">Instagram <span class="text-red-500">*</span></label>
                                        <input type="url" name="instagram" class="form-control" id="instagram" placeholder="eg:Instagram.com/xyz" required>
                                    </div>
                                    
                                    
                                    <!--<div>
                                        <label for="instagram" class="form-label mb-0">Instagram</label>
                                        <input type="url" class="form-control" id="instagram" placeholder="eg:Instagram.com/xyz">
                                    </div>-->
                                    <div>
                                        <label for="linkedIn" class="form-label mb-0">LinkedIn</label>
                                        <input type="url" name="linkedin" class="form-control" id="linkedIn" placeholder="eg:LinkedIn.com/xyz">
                                    </div>
                                    <!--<div>
                                        <label for="linkedIn" class="form-label mb-0">LinkedIn</label>
                                        <input type="url" class="form-control" id="linkedIn" placeholder="eg:LinkedIn.com/xyz">
                                    </div>-->
                                </div>
                            </div>
                            <div class="text-end action_btns pb-2">
                                <a class="btn btn_secondary me-1" href="#">Cancel</a>
                                <button type="submit" class="btn btn_primary ms-1">Register Business</button>
                                <!--<a class="btn btn_primary ms-1" href="#">Register</a>-->
                            </div>
                        </form>
                        
                        <div class="text-center pt-4">
                            <a class="btn btn_danger" href="#"><span class="d-flex align-items-center"><span class="text-danger pe-2 fw-bold" style="font-size:25px">G</span><i>Sign in with Google</i></span></a>
                        </div>
                    </div>
                    
                </div>    
            </div>
        </div>
    </section>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview');
            const noImage = document.getElementById('noImage');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = () => {
                    preview.src = reader.result;
                    preview.classList.remove('hidden');
                    noImage.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-guest-layout>