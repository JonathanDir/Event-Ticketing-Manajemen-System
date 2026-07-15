<div class="navbar bg-white shadow-md sticky top-0 z-50 border-b border-gray-100 px-6">

    {{-- LEFT --}}
    <div class="navbar-start">

        <a href="{{ route('home') }}" class="flex items-center gap-3">

          
            <div>

                <h2 class="font-extrabold text-2xl text-[#1B3891] ml-25 mb-1">
                    BengTix
                </h2>

                <p class="text-xs text-gray-500 -mt-1 ml-27">
                    Beli Tiket Auto Asix
                </p>

            </div>

        </a>

    </div>



    {{-- CENTER --}}
    <div class="navbar-center hidden lg:flex">

        @guest

        <label class="input input-bordered flex items-center gap-2 w-96 rounded-xl">

            🔍

            <input
                type="text"
                class="grow"
                placeholder="Cari event..." />

        </label>

        @endguest

    </div>



    {{-- RIGHT --}}
    <div class="navbar-end gap-3">

        @guest

        <a
            href="{{ route('login') }}"
            class="btn bg-[#1B3891] border-0 text-white hover:bg-[#16307B] rounded-xl">

            Login

        </a>

        <a
            href="{{ route('register') }}"
            class="btn bg-white border-[#1B3891] text-[#1B3891] hover:bg-[#1B3891] hover:text-white rounded-xl">

            Register

        </a>

        @endguest



        @auth

        <div class="dropdown dropdown-end">

            <label tabindex="0"
                   class="btn btn-ghost rounded-xl">

                <div class="avatar placeholder">

                    <div class="bg-[#1B3891] text-white rounded-full w-10 my-2">

                        <span> 

                            {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                        </span>

                    </div>

                </div>

                <div class="hidden md:block text-left ml-2">

                    <div class="font-semibold text-gray-800">

                        {{ Auth::user()->name }}

                    </div>

                    <div class="text-xs text-gray-500">

                        Administrator

                    </div>

                </div>

            </label>



            <ul tabindex="0"
                class="dropdown-content mt-3 w-60 bg-white rounded-2xl shadow-xl border border-gray-100 menu p-2">

                <li>

                    <a href="{{ route('dashboard') }}">

                        🏠 Dashboard

                    </a>

                </li>

                <li>

                    <a href="{{ route('profile.edit') }}">

                        👤 Edit Profile

                    </a>

                </li>

                <div class="divider my-1"></div>

                <li>

                    <form
                        method="POST"
                        action="{{ route('logout') }}">

                        @csrf

                        <button
                            type="submit"
                            class="text-red-500">

                            🚪 Logout

                        </button>

                    </form>

                </li>

            </ul>

        </div>

        @endauth

    </div>

</div>