@extends('layouts.master')

@section('title', 'Dtp')
@section('og:title', 'Dtp')
@section('og:description', 'DTP')
@section('og:image', '')

@section('og:url', url()->current())

@section('twitter:title', 'DTP')
@section('twitter:description', 'DTP')
@section('twitter:image', '')
@section('content')
@push('styles')
<style>
  html {
    scroll-behavior: smooth;
  }

  .hidden {
    display: none;
  }
</style>
@endpush
      <div id="custom-carousel" class="relative w-full">
  <div class="relative h-[13rem] overflow-hidden md:h-[30rem]">
    <div class="carousel-item absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0"
      data-carousel-item="0">
      <img src="https://dtp.com.pk/1.jpg"
        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 brightness-50"
        alt="Slide 1" />
      <div class="absolute bottom-12 left-1/2 transform -translate-x-1/2 text-center text-white">
        <h2 class="text-xl font-semibold"> Focus on Quality, Delivering Excellence</h2>
      </div>
    </div>

    <div class="carousel-item absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0"
      data-carousel-item="1">
      <img src="https://dtp.com.pk/2.jpg"
        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 brightness-50"
        alt="Slide 2" />
      <div class="absolute bottom-12 left-1/2 transform -translate-x-1/2 text-center text-white">
        <h2 class="text-xl font-semibold">Empowering Your Industry with World-Class Alloys and Raw Materials</h2>
      </div>
    </div>

    <div class="carousel-item absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0"
      data-carousel-item="2">
      <img src="https://dtp.com.pk/3.jpg"
        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 brightness-50"
        alt="Slide 3" />
     <div class="absolute bottom-12 left-1/2 transform -translate-x-1/2 text-center text-white bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 p-6 rounded-lg shadow-lg">
  <h2 class="text-2xl font-bold mb-4">Why Choose Us?</h2>
  <ul class="space-y-2 text-lg font-medium">
    <li class="flex items-center gap-2">
      <span class="text-green-400 text-xl">✔</span>
      <span>Consistent Quality Standards</span>
    </li>
    <li class="flex items-center gap-2">
      <span class="text-green-400 text-xl">✔</span>
      <span>Competitive Pricing</span>
    </li>
    <li class="flex items-center gap-2">
      <span class="text-green-400 text-xl">✔</span>
      <span>Reliable Global Supply Chain</span>
    </li>
  </ul>
</div>

    </div>
  </div>

  <!-- Previous Button -->
  <button type="button" class="absolute top-0 left-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" onclick="prevSlide()">
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50">
      <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="https://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
      </svg>
      <span class="sr-only">Previous</span>
    </span>
  </button>

  <!-- Next Button -->
  <button type="button" class="absolute top-0 right-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" onclick="nextSlide()">
    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50">
      <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="https://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
      </svg>
      <span class="sr-only">Next</span>
    </span>
  </button>
</div>
 <section class="my-24 mx-4 sm:mx-16" id="About" style="scroll-margin-top: 200px;">
    <h3 class="text-center text-blue-950 text-3xl font-bold uppercase">About Us</h3>
    <p>At <strong>Adaptive Solutions, trading as DTP</strong>, we pride ourselves on sourcing only the finest quality raw materials from trusted suppliers worldwide. Each product in our portfolio is carefully selected to meet rigorous industry standards, ensuring exceptional performance and reliability. From procurement to delivery, we are committed to providing top-grade materials that empower industries such as automotive, aerospace, construction, and engineering to achieve superior results.</p>
    <div class="flex items-center justify-center">
      <div class="mt-5 w-full sm:w-[800px] bg-gray-200 rounded-md">
        
      </div>
    </div>
  </section>
 
  <section class="mt-4 mx-4 sm:mx-16" style="scroll-margin-top: 200px;" id="products">
    <div>
      <h3 class="text-center text-blue-950 text-3xl font-bold uppercase">
        Fueling Innovation Across Industries
      </h3>
      <p class="mt-2 text-center">
        Whether it's automotive, aerospace, construction, or engineering, our alloys and raw materials are designed to enhance performance, durability, and precision in every application.  
      </p>
      
    </div>
  </section>
  <section class="bg-gray-100 my-5 py-16">
    <div class="mx-4 sm:mx-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="shadow-lg" id="luxury-van" style="scroll-margin-top: 200px;">
          <h3 class="mt-2 text-blue-950 font-bold text-xl text-center uppercase">
            Silicon Metal 3303
          </h3>
          <div class="mt-2">
            <img src="https://dtp.com.pk/images/Metallurgical.jpg" alt="Luxury VAN" class="w-full h-auto sm:h-[250px]" />
          </div>
          <div class="mt-2 p-4">
            <p>Silicon Metal 3303: Premium-grade silicon metal (3303 specification) with consistent purity and low impurity levels. Ideal for use in aluminium-silicon alloys, it enhances strength and durability in casting applications. Additionally, it serves critical roles in electronics, semiconductors, and chemical manufacturing processes.</p>
          </div>
        </div>
        <div class="shadow-lg" id="luxury-suv" style="scroll-margin-top: 200px;">
          <h3 class="mt-2 text-blue-950 font-bold text-xl text-center uppercase">
            Silicon Waffle (AlSi50)
          </h3>
          <div class="mt-2">
            <img src="https://dtp.com.pk/images/AlMn20.jpg" alt="Luxury SUV" class="w-full h-auto sm:h-[250px]" />
          </div>
          <div class="mt-2 p-4">
            <p>High-performance aluminium-silicon master alloy with a 50% silicon composition. Known for its exceptional wear resistance and casting properties, AlSi50 is a preferred choice for creating durable and lightweight components in the automotive, machinery, and engineering industries.</p>

          </div>
        </div>
        <div class="shadow-lg" id="luxury-sedan" style="scroll-margin-top: 200px;">
          <h3 class="mt-2 text-blue-950 font-bold text-xl text-center uppercase">
            Magnesium Ingots 99.9%
          </h3>
          <div class="mt-2">
            <img src="https://dtp.com.pk/images/copper ignots.jpg" alt="Luxury Sedan" class="w-full h-auto sm:h-[250px]"/>
          </div>
          <div class="mt-2 p-4">
            <p>High-quality magnesium ingots designed to meet the demands of modern industries. These ingots offer excellent light-weighting properties, corrosion resistance, and superior machinability, making them essential for producing high-performance alloys in the automotive, aerospace, and construction sectors.</p>

          </div>
        </div>
        <div class="shadow-lg" id="luxury-sedan" style="scroll-margin-top: 200px;">
          <h3 class="mt-2 text-blue-950 font-bold text-xl text-center uppercase">
            AlTi5B1 Coil
          </h3>
          <div class="mt-2">
            <img src="https://dtp.com.pk/images/Aluminum Titanium Boron Coil.jpg" alt="Luxury Sedan" class="w-full h-auto sm:h-[250px]"/>
          </div>
          <div class="mt-2 p-4">
            <p> Precision-engineered aluminium-titanium-boron master alloy coils with a 5% titanium and 1% boron composition. These coils are widely used for grain refinement in aluminium casting, ensuring enhanced strength, uniform microstructures, and superior end-product quality in various industrial applications.. </p>
          </div>
        </div>

        <div class="shadow-lg" id="luxury-sedan" style="scroll-margin-top: 200px;">
          <h3 class="mt-2 text-blue-950 font-bold text-xl text-center uppercase">
            Ceramic Foam Filter
          </h3>
          <div class="mt-2">
            <img src="https://dtp.com.pk/images/Ceramic Foam Filter.jpg" alt="Luxury Sedan" class="w-full h-auto sm:h-[250px]"/>
          </div>
          <div class="mt-2 p-4">
            <p>Our ceramic filters ensure the removal of impurities and inclusions, improving the quality of molten metal and the final cast. Available in various sizes and specifications, they are perfect for a wide range of foundry processes:</p>
            <ul>
            <li>Porosity Options: 30 PPI (pores per inch) for effective filtration.<br /><br /></li>
            <li>Sizes: 40mm, 50mm, 12x12, and 15x15, catering to diverse casting&nbsp;requirements.</li>
            </ul>
          </div>
        </div>

        <div class="shadow-lg" id="luxury-sedan" style="scroll-margin-top: 200px;">
          <h3 class="mt-2 text-blue-950 font-bold text-xl text-center uppercase">
            Ceramic Cone
          </h3>
          <div class="mt-2">
            <img src="https://dtp.com.pk/images/Ceramic Cone.jpg" alt="Luxury Sedan" class="w-full h-auto sm:h-[250px]"/>
          </div>
          <div class="mt-2 p-4">
            <p> Crafted for reliability and precision, our ceramic cones facilitate the smooth flow of molten metal into molds, reducing turbulence and ensuring superior casting results.
              Choose our premium ceramic solutions to achieve cleaner casts, reduced defects, and improved production efficiency in your foundry operations.</p>
          </div>
        </div>
        <div class="shadow-lg" id="luxury-sedan" style="scroll-margin-top: 200px;">
          <h3 class="mt-2 text-blue-950 font-bold text-xl text-center uppercase">
            Chromium Alloying Tablets (Cr75%/80%/85%)
          </h3>
          <div class="mt-2">
            <img src="https://dtp.com.pk/images/Chromium Alloying Tablets.jpg" alt="Luxury Sedan" class="w-full h-auto sm:h-[250px]"/>
          </div>
          <div class="mt-2 p-4">
            <p> Our premium Chromium Alloy Tablets are available in 75%, 80%, and 85% chromium content, ensuring optimal performance for diverse industrial applications. These master alloys are precision-engineered to enhance wear resistance, corrosion protection, and heat tolerance in metallurgical processes. Ideal for steelmaking, casting, and specialty alloys, our tablets guarantee consistent quality and efficiency in production. Choose from a range of chromium concentrations to meet your specific requirements.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="my-24 mx-4 sm:mx-16" style="scroll-margin-top: 200px;" id="Test-Reports">
    <div>
      <h3 class="text-center text-blue-950 text-3xl font-bold uppercase">
        Test Reports
      </h3>
    </div>
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-5" id="Magnesium-Ingots-inspection-Sheet" style="scroll-margin-top: 200px;">
      <div>
        <img src="https://dtp.com.pk/tr1.jpg" alt="Airport Transfer" />
      </div>
      <div>
        <h3 class="text-xl font-semibold text-blue-950 uppercase">
          Magnesium Ingots 99.9% - Product Quality Inspection Sheet

        </h3>
        <p class="mt-2">
         Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat
        </p>
      </div>
    </div>
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-5" id="Silicon-Metal-Product-Quality-Inspection-Sheet" style="scroll-margin-top: 200px;">
      <div class="order-none md:order-2">
        <img src="https://dtp.com.pk/tr2.jpg" alt="Corporate Transfer" />
      </div>
      <div class="order-none sm:order-1">
        <h3 class="text-xl font-semibold text-blue-950 uppercase">
          Silicon Metal 99.9% - Product Quality Inspection Sheet
        </h3>
        <p class="mt-2">
          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat
        </p>
      </div>
    </div>
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-5" id="Silicon-Waffle-Product-Quality-Inspection-Sheet" style="scroll-margin-top: 200px;">
      <div>
        <img src="https://dtp.com.pk/tr3.jpg" alt="Wedding" />
      </div>
      <div>
        <h3 class="text-xl font-semibold text-blue-950 uppercase">
          Silicon Waffle 50% (AlSi50) - Product Quality Inspection Sheet
        </h3>
        <p class="mt-2">
         Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat
        </p>
      </div>
    </div>
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-5" id="AlTi5B1-Coil-Product-Quality-Inspection-Sheet" style="scroll-margin-top: 200px;">
      <div class="order-none md:order-2">
        <img src="https://dtp.com.pk/tr4.jpg" alt="tr4" />
      </div>
      <div class="order-none md:order-1">
        <h3 class="text-xl font-semibold text-blue-950 uppercase">
          AlTi5B1 Coil - Product Quality Inspection Sheet
        </h3>
        <p class="mt-2">
          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat
        </p>
      </div>
    </div>
  </section>


<section class="my-24 mx-4 sm:mx-16 text-center" style="scroll-margin-top: 200px;" id="contactus">
    <h3 class="text-3xl font-bold  text-blue-950 uppercase">Contact us today</h3>
    <p class="mt-2">
      Your trusted supplier for high-quality alloys and raw materials.

    </p>
   
    <!-- Phone Number1 -->
    <p class="mt-2 text-lg font-medium text-black flex flex-col">
        <a href="tel:+923007296974" class="hover:underline">
          (+92) 300 7296974
        </a>
      <b>OR</b>
         <a href="" class="hover:underline">
           (+92) 304 9100192
        </a>
     
    </p>
    <div class="mt-4 flex justify-center">
        <a
            href="tel:+923007296974"
            class="flex items-center gap-3 px-6 py-3 rounded-full border border-gray-300 shadow-md hover:bg-gray-100"
        >
           <svg xmlns="https://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill text-blue-950" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
      </svg>


            Call
        </a>
    </div>
   <br>
  
  <hr>

<!-- Phone Number 2 -->
   
    <div class="mt-4 flex justify-center">
        <a
            href="tel:+923055744277"
            class="flex items-center gap-3 px-6 py-3 rounded-full border border-gray-300 shadow-md hover:bg-gray-100"
        >
     
          
          <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="32" height="32" viewBox="0 0 48 48">
<path fill="#fff" d="M4.868,43.303l2.694-9.835C5.9,30.59,5.026,27.324,5.027,23.979C5.032,13.514,13.548,5,24.014,5c5.079,0.002,9.845,1.979,13.43,5.566c3.584,3.588,5.558,8.356,5.556,13.428c-0.004,10.465-8.522,18.98-18.986,18.98c-0.001,0,0,0,0,0h-0.008c-3.177-0.001-6.3-0.798-9.073-2.311L4.868,43.303z"></path><path fill="#fff" d="M4.868,43.803c-0.132,0-0.26-0.052-0.355-0.148c-0.125-0.127-0.174-0.312-0.127-0.483l2.639-9.636c-1.636-2.906-2.499-6.206-2.497-9.556C4.532,13.238,13.273,4.5,24.014,4.5c5.21,0.002,10.105,2.031,13.784,5.713c3.679,3.683,5.704,8.577,5.702,13.781c-0.004,10.741-8.746,19.48-19.486,19.48c-3.189-0.001-6.344-0.788-9.144-2.277l-9.875,2.589C4.953,43.798,4.911,43.803,4.868,43.803z"></path><path fill="#cfd8dc" d="M24.014,5c5.079,0.002,9.845,1.979,13.43,5.566c3.584,3.588,5.558,8.356,5.556,13.428c-0.004,10.465-8.522,18.98-18.986,18.98h-0.008c-3.177-0.001-6.3-0.798-9.073-2.311L4.868,43.303l2.694-9.835C5.9,30.59,5.026,27.324,5.027,23.979C5.032,13.514,13.548,5,24.014,5 M24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974 M24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974C24.014,42.974,24.014,42.974,24.014,42.974 M24.014,4C24.014,4,24.014,4,24.014,4C12.998,4,4.032,12.962,4.027,23.979c-0.001,3.367,0.849,6.685,2.461,9.622l-2.585,9.439c-0.094,0.345,0.002,0.713,0.254,0.967c0.19,0.192,0.447,0.297,0.711,0.297c0.085,0,0.17-0.011,0.254-0.033l9.687-2.54c2.828,1.468,5.998,2.243,9.197,2.244c11.024,0,19.99-8.963,19.995-19.98c0.002-5.339-2.075-10.359-5.848-14.135C34.378,6.083,29.357,4.002,24.014,4L24.014,4z"></path><path fill="#40c351" d="M35.176,12.832c-2.98-2.982-6.941-4.625-11.157-4.626c-8.704,0-15.783,7.076-15.787,15.774c-0.001,2.981,0.833,5.883,2.413,8.396l0.376,0.597l-1.595,5.821l5.973-1.566l0.577,0.342c2.422,1.438,5.2,2.198,8.032,2.199h0.006c8.698,0,15.777-7.077,15.78-15.776C39.795,19.778,38.156,15.814,35.176,12.832z"></path><path fill="#fff" fill-rule="evenodd" d="M19.268,16.045c-0.355-0.79-0.729-0.806-1.068-0.82c-0.277-0.012-0.593-0.011-0.909-0.011c-0.316,0-0.83,0.119-1.265,0.594c-0.435,0.475-1.661,1.622-1.661,3.956c0,2.334,1.7,4.59,1.937,4.906c0.237,0.316,3.282,5.259,8.104,7.161c4.007,1.58,4.823,1.266,5.693,1.187c0.87-0.079,2.807-1.147,3.202-2.255c0.395-1.108,0.395-2.057,0.277-2.255c-0.119-0.198-0.435-0.316-0.909-0.554s-2.807-1.385-3.242-1.543c-0.435-0.158-0.751-0.237-1.068,0.238c-0.316,0.474-1.225,1.543-1.502,1.859c-0.277,0.317-0.554,0.357-1.028,0.119c-0.474-0.238-2.002-0.738-3.815-2.354c-1.41-1.257-2.362-2.81-2.639-3.285c-0.277-0.474-0.03-0.731,0.208-0.968c0.213-0.213,0.474-0.554,0.712-0.831c0.237-0.277,0.316-0.475,0.474-0.791c0.158-0.317,0.079-0.594-0.04-0.831C20.612,19.329,19.69,16.983,19.268,16.045z" clip-rule="evenodd"></path>
</svg>


           For Import/Export Inquiries
        </a>
    </div>

   
  
    <p class="mt-6">
        or email us at <br>
        <a href="mailto:contact@dtp.com.pk" class="text-blue-600 font-semibold hover:underline">
          contact@dtp.com.pk 
        </a>
    </p>
</section>



                                                

 @endsection
 @push('scripts')




<script>

  function showContent(sectionId) {
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => {
      section.classList.add('hidden');
    });
    document.getElementById(sectionId).classList.remove('hidden');
    document.querySelectorAll('.formButtons button').forEach(btn => {
      btn.classList.remove('bg-black');
      btn.classList.add('bg-transparent');
    });
    event.target.classList.remove('bg-transparent');
    event.target.classList.add('bg-black');
  }
</script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const carouselItems = document.querySelectorAll(".carousel-item");
    let currentSlide = 0;
    let autoRotate;
    function showSlide(index) {
      carouselItems.forEach((item, i) => {
        item.classList.toggle("opacity-100", i === index);
        item.classList.toggle("opacity-0", i !== index);
      });
      currentSlide = index;
    }
    function nextSlide() {
      showSlide((currentSlide + 1) % carouselItems.length);
    }
    function prevSlide() {
      showSlide((currentSlide - 1 + carouselItems.length) % carouselItems.length);
    }
    function startAutoRotate() {
      autoRotate = setInterval(nextSlide, 3000);
    }
    function stopAutoRotate() {
      clearInterval(autoRotate);
    }
    const carouselContainer = document.getElementById("custom-carousel");
    carouselContainer.addEventListener("mouseenter", stopAutoRotate);
    carouselContainer.addEventListener("mouseleave", startAutoRotate);
    showSlide(currentSlide);
    startAutoRotate();
    document.querySelector('[onclick="nextSlide()"]').onclick = nextSlide;
    document.querySelector('[onclick="prevSlide()"]').onclick = prevSlide;
  });
</script>



@endpush