@extends('master.admin-panel')
@section('main-content')


<div class="w-full min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full mx-auto">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-t-2xl shadow-sm p-8 text-white">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-500 rounded-full">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-4xl font-bold">Add New Doctor</h1>
                    <p class="text-blue-100 mt-1">Create a professional profile for your medical team</p>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="bg-white shadow-xl p-8 sm:p-12 rounded-b-2xl">
            <form action="/admin-panel/edit-doctor" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$doctor->id}}">
                <!-- Basic Information Section -->
                <div class="mb-10">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b-2 border-blue-200 flex items-center gap-2">
                        <span class="bg-blue-100 text-blue-600 rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold">1</span>
                        Basic Information
                    </h2>

                    <!-- Doctor Image -->
                    <div class="mb-8">
                        <label for="image_url" class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"/>
                            </svg>
                            Profile Image URL
                        </label>
                        <input type="url" id="image_url" value="{{$doctor->image}}" name="image_url" 
                            placeholder="https://example.com/image.jpg"
                            class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition placeholder-gray-400 text-gray-700">
                        <p class="text-xs text-gray-500 mt-2">Enter the full URL of the doctor's profile image</p>
                    </div>

                    <!-- Doctor Name -->
                    <div class="mb-8">
                        <label for="name" class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" value="{{$doctor->name}}" name="name" 
                            placeholder="Dr. John Smith"
                            class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition placeholder-gray-400 text-gray-700"
                            required>
                    </div>

                    <!-- Designation -->
                    <div class="mb-8">
                        <label for="designation" class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.414l4 4v10.172A2 2 0 0114 18H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H7a1 1 0 01-1-1v-6z"/>
                            </svg>
                            Designation <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="designation" value="{{$doctor->designation}}" name="designation" 
                            placeholder="e.g., Cardiologist, Surgeon, Pediatrician"
                            class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition placeholder-gray-400 text-gray-700"
                            required>
                    </div>

                    <!-- Short Bio -->
                    <div class="mb-8">
                        <label for="short_bio" class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-2.12-2.121A1.5 1.5 0 0011.38 2H4.5zm6 10a1 1 0 10-2 0 1 1 0 002 0z" clip-rule="evenodd"/>
                            </svg>
                            Short Biography <span class="text-red-500">*</span>
                        </label>
                        <textarea id="short_bio" name="short_bio" rows="5"
                            placeholder="Brief description about the doctor (experience, specialization, achievements, etc.)"
                            class="w-full px-5 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition placeholder-gray-400 text-gray-700 resize-none"
                            required>{{$doctor->short_bio}}</textarea>
                    </div>
                </div>

                <!-- Social Media Section -->
                <div class="mb-10">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b-2 border-blue-200 flex items-center gap-2">
                        <span class="bg-blue-100 text-blue-600 rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold">2</span>
                        Social Media Links (Optional)
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Twitter Link -->
                        <div>
                            <label for="twitter_link" class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 01.77 16.251a11.616 11.616 0 006.29 1.843"/>
                                </svg>
                                Twitter
                            </label>
                            <input type="url" id="twitter_link" value="{{$doctor->twitter_link}}" name="twitter_link" 
                                placeholder="https://twitter.com/username"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition placeholder-gray-400 text-gray-700">
                        </div>

                        <!-- Facebook Link -->
                        <div>
                            <label for="facebook_link" class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 0C4.477 0 0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.879V12.89h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.989C16.343 19.128 20 14.991 20 10c0-5.523-4.477-10-10-10"/>
                                </svg>
                                Facebook
                            </label>
                            <input type="url" id="facebook_link" value="{{$doctor->facebook_link}}" name="facebook_link" 
                                placeholder="https://facebook.com/username"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition placeholder-gray-400 text-gray-700">
                        </div>

                        <!-- LinkedIn Link -->
                        <div>
                            <label for="linkedin_link" class="block text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M16.337 4.637a2 2 0 00-1.414-.586h-9.846a2 2 0 00-2 2v9.846a2 2 0 002 2h9.846a2 2 0 002-2V6.051a2 2 0 00-.586-1.414zM6.5 9a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm5 7h-2v-4a1 1 0 00-1-1H7v3H5v-5h2v1a3 3 0 015 2.82v2.18z"/>
                                </svg>
                                LinkedIn
                            </label>
                            <input type="url" id="linkedin_link" value="{{$doctor->linkedin_link}}" name="linkedin_link" 
                                placeholder="https://linkedin.com/in/username"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-700 focus:border-transparent transition placeholder-gray-400 text-gray-700">
                        </div>
                    </div>
                </div>

                <!-- isActive check box -->
                <div class="mb-10">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b-2 border-blue-200 flex items-center gap-2">
                        <span class="bg-blue-100 text-blue-600 rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold">3</span>
                        Doctor Status
                    </h2>

                    <div class="flex items-center gap-3">
                            <label for="linkedin_link" class=" text-sm font-bold text-gray-800">
                                Is Active
                            </label>
                            <input type="checkbox" {{$doctor->isActive == 1 ? "checked" : ""}} name="isActive">
                        </div>
                </div>
                
                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gray-200">
                    <button type="submit" class="flex-1 px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-800 text-white font-bold rounded-lg hover:shadow-lg transform hover:scale-105 transition duration-300 flex items-center justify-center gap-2 text-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Save
                    </button>
                    <button type="button" class="flex-1 px-8 py-4 bg-gray-200 text-gray-800 font-bold rounded-lg hover:bg-gray-300 transition duration-300 flex items-center justify-center gap-2 text-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection