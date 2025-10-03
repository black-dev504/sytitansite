<footer class="flex flex-col justify-between bg-[#101010] text-white lg:py-16 lg:px-24 md:p-8 p-4">
    <div class="w-full flex md:flex-row flex-col justify-between">

        <div>
            <a href="{{ route('home') }}" class="w-fit">
                <img src="{{ asset('assets/images/footerlogo.svg') }}" alt="logo" class="w-[184px] h-[30px] mb-3">
            </a>
            <p>&copy; {{ date('Y') }} SYTITAN KENNEL. All rights reserved.</p>
        </div>

        <div class="flex gap-20 md:mt-0 mt-8">
            <div>
                <h3 class="font-bold">Product</h3>

                <div class="flex flex-col gap-3 mt-3 text-[#D0D5DD]">
                    <a href="">Home</a>
                    <a href="">About</a>
                    <a href="">Contact</a>
                    <a href="">Privacy</a>
                </div>
            </div>

{{--            <div>--}}
{{--                <h3 class="font-bold">Company</h3>--}}

{{--                <div class="flex flex-col gap-3 mt-3 text-[#D0D5DD]">--}}
{{--                    <a href="{{ route('contact.index') }}">Contact</a>--}}
{{--                    <a href="#">Careers</a>--}}
{{--                    <a href="{{ route('privacy-policy') }}">Privacy Policy</a>--}}
{{--                    <a href="#">Refer and Earn</a>--}}
{{--                    <a href="{{ route('faq') }}">FAQ</a>--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
    </div>

    <div
        class="flex flex-col lg:flex-row items-center justify-center gap-4 text-center lg:justify-end pt-8 border-t mt-24">

        <div class="flex items-center gap-6">
            <a href="https://www.instagram.com/getkrystalhr?igsh=NGo4YmRuenZ1cWIx&utm_source=qr" target="_blank"
               rel="noopener noreferrer">
                <x-icons.instagram />
            </a>
            <a href="https://www.tiktok.com/@sytitan?_t=ZM-8xwGQQ0YMdB&_r=1" target="_blank" rel="noopener noreferrer">
                <x-icons.tiktok />
            </a>
            <a href="https://www.facebook.com/share/198j9aDnkT/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer">
                <x-icons.facebook />
            </a>
            <a href="https://youtube.com/@sytitan?si=dRiIl9EusGVT7jdv" target="_blank" rel="noopener noreferrer">
                <x-icons.youtube />
            </a>
        </div>
    </div>
</footer>
