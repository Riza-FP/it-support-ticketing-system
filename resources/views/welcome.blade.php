<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Support Ticketing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .clip-diagonal {
            /* Creates the diagonal split drawing the eye to the center */
            clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%);
        }
        @media (max-width: 1024px) {
            .clip-diagonal { clip-path: none; }
        }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased min-h-screen relative overflow-x-hidden flex flex-col lg:flex-row">

    <!-- LEFT SIDE: Deep Navy / Blue Background (Form and Content) -->
    <div class="relative w-full lg:w-[60%] min-h-screen bg-[#0A192F] clip-diagonal flex flex-col z-10 lg:pr-24 shadow-2xl">
        
        <!-- Playful Geometric Accents Removed -->
        
        <!-- Navbar Area -->
        <div class="flex justify-between items-center p-8 lg:px-16 lg:py-10 z-20">
            <div class="text-white font-extrabold text-2xl tracking-tighter flex items-center gap-2">
                <!-- Logo Removed -->
            </div>
            <div>
                <a href="/login" class="text-sm font-semibold text-white/80 hover:text-white transition-colors bg-white/5 hover:bg-white/10 px-5 py-2.5 rounded-full border border-white/10">Admin Login</a>
            </div>
        </div>

        <!-- Form Area -->
        <div class="flex-grow flex flex-col justify-center p-8 lg:px-16 z-20 pb-20">
            
            <!-- Bold Typography -->
            <h1 class="text-6xl lg:text-8xl font-extrabold text-white mb-4 tracking-tighter leading-none">
                <span class="text-blue-500">IT</span> Support
            </h1>
            <p class="text-blue-100/70 mb-10 max-w-md text-lg font-medium">We're here to help. Submit your issue below and our engineering team will get you back online instantly.</p>

            @if(session('success'))
                <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-2xl relative mb-8 backdrop-blur-md" role="alert">
                    <strong class="font-bold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Success!
                    </strong>
                    <span class="block sm:inline mt-1 text-green-200/80">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('ticket.store') }}" method="POST" class="space-y-6 max-w-lg">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-blue-200/80 mb-2">Full Name</label>
                        <input type="text" name="name" id="name" required class="block w-full rounded-xl border-white/10 bg-white/5 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500 placeholder-blue-200/30 px-5 py-3.5 transition-all outline-none" placeholder="Jane Doe">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-blue-200/80 mb-2">Email Address</label>
                        <input type="email" name="email" id="email" required class="block w-full rounded-xl border-white/10 bg-white/5 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500 placeholder-blue-200/30 px-5 py-3.5 transition-all outline-none" placeholder="jane@company.com">
                    </div>
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-blue-200/80 mb-2">Issue Category</label>
                    <select name="category" id="category" required class="block w-full rounded-xl border-white/10 bg-white/5 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500 px-5 py-3.5 appearance-none transition-all outline-none cursor-pointer">
                        <option value="Hardware" class="bg-[#0A192F]">Hardware (Computer, Monitor, etc.)</option>
                        <option value="Software" class="bg-[#0A192F]">Software (App Crashing, License)</option>
                        <option value="Network" class="bg-[#0A192F]">Network (Wi-Fi, VPN, Internet)</option>
                        <option value="Access" class="bg-[#0A192F]">Account Access (Password Reset)</option>
                        <option value="Other" class="bg-[#0A192F]">Other</option>
                    </select>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-blue-200/80 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3" required class="block w-full rounded-xl border-white/10 bg-white/5 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500 placeholder-blue-200/30 px-5 py-3.5 transition-all outline-none" placeholder="Please provide details..."></textarea>
                </div>

                <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center gap-3 py-4 px-10 border border-transparent rounded-xl shadow-2xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 focus:ring-offset-[#0A192F] transition-all duration-300 hover:-translate-y-1">
                    Submit Ticket
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- RIGHT SIDE: White Background & Central Illustration -->
    <div class="relative w-full lg:w-[40%] min-h-[50vh] lg:min-h-screen bg-[#F8FAFC] flex items-center justify-center p-8 lg:p-0 lg:-ml-12 z-0 overflow-hidden">
        
        <!-- Wavy Purple & Geometric Highlights -->
        <div class="absolute top-20 right-20 w-24 h-24 rounded-full border-[6px] border-purple-200/50 animate-[spin_10s_linear_infinite] border-dashed"></div>
        <div class="absolute bottom-32 right-1/4 w-8 h-8 rounded-full bg-blue-300/40 animate-bounce"></div>
        <div class="absolute top-1/4 left-1/4 w-4 h-4 rounded-full bg-purple-400/40"></div>
        
        <!-- Wavy Background Pattern -->
        <svg class="absolute bottom-0 right-0 text-purple-100 w-64 h-64 transform translate-x-1/4 translate-y-1/4" fill="currentColor" viewBox="0 0 100 100">
            <path d="M0 50 Q 25 20, 50 50 T 100 50" fill="none" stroke="currentColor" stroke-width="3" />
            <path d="M0 70 Q 25 40, 50 70 T 100 70" fill="none" stroke="currentColor" stroke-width="3" />
            <path d="M0 90 Q 25 60, 50 90 T 100 90" fill="none" stroke="currentColor" stroke-width="3" />
        </svg>

        <!-- Circular Cutout / Focal Point -->
        <div class="relative w-72 h-72 lg:w-96 lg:h-96 bg-white rounded-full shadow-[0_20px_50px_rgba(0,0,0,0.08)] flex items-center justify-center ml-0 lg:ml-12 z-10 transition-transform duration-700 hover:scale-105 border border-gray-100">
            
            <!-- Stylized Headset Illustration -->
            <div class="relative text-blue-600 drop-shadow-xl">
                <svg class="w-32 h-32 lg:w-48 lg:h-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z" />
                    <path d="M12 2v2" />
                    <path d="M12 20v2" />
                    <circle cx="12" cy="12" r="3" class="fill-blue-100" />
                </svg>
            </div>
            
            <!-- Floating Mail/Notification Secondary Icon -->
            <div class="absolute -top-4 -right-4 bg-white p-5 rounded-2xl shadow-xl flex items-center justify-center animate-bounce border border-gray-50">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            
            <!-- Second Floating Icon (Gear/Tech) -->
            <div class="absolute -bottom-6 -left-6 bg-blue-600 p-4 rounded-full shadow-lg flex items-center justify-center animate-pulse border-4 border-white">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            
        </div>
    </div>

</body>
</html>
