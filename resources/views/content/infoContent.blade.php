@extends('layouts.master')
@section('title', 'รถเช่ากรุงเทพ รถเช่าภูเก็ต รถเช่าเชียงใหม่ เช่ารถขับเอง ราคาถูก ไม่ต้องใช้บัตรเครดิต | โปรโมชั่น'.$data['content']->content_title )
@section('description', 'เช่ารถกรุงเทพ LuvDrive car rent a car เช่ารถง่าย เงื่อนไขไม่ยุ่งยาก เราคือ บริษัทรถเช่าอันดับ 1 จะต้องเสียเวลาในการค้นหารถเช่าอยู่ทำไม  LuvDrive ผู้ให้บริการค้นหาบริษัทเช่ารถ รายวัน ราคาถูกในปี 2020 มีรถหลากแบบทั้ง รถตู้ รถ SUV รถ Eco ไว้ในที่เดียว บริษัท บลิส แอสเสท คอร์ปอเรชั่น จำกัด ผู้ให้บริการเช่ารถหรู เช่ารถโตโยต้า เช่ารถฮอนดา เช่ารถนิสสัน ในเขตกรุงเทพและบริมณฑล ภายใต้แบรนด์ LuvDrive มีรถเช่ามากกว่า 100 คัน อีกทั้งเช่ารถกับเลิฟไดร์ฟ อุ่นใจได้คืนเงินประกันทันที, '.$data['content']->content_title)
@section('keyword', 'เช่ารถได้คืนเงินประกันทันที, คืนเงินประกันทันที, ไม่ต้องใช้บัตรเครดิต, เช่ารถกรุงเทพ, รถเช่าภูเก็ต รถเช่าเชียงใหม่, รถเช่า, เช่ารถ, เช่ารถขับเอง, บริษัทรถเช่า, บริการรถเช่า, บริการ เช่ารถ, รถเช่า, ราคาถูก, รายวัน, ขับเอง, รถตู้, รถ suv, รถ eco car,เช่ารถ, รถเช่า, รถเช่าหรู, รถเช่ากรุงเทพ, รถเช่ากทม, รถเช่าขับเอง, รถเช่าพร้อมคนขับ, รถเช่าดอนเมือง, รถเช่ารายเดือน, รถเช่านนทบุรี, รถเช่าราคาถูก, รถเช่ารายวัน, รถเช่ารายปี, รถเช่าสมุทรปราการ, รถเช่าสุวรรณภูมิ, รถเช่าภูเก็ต, รถเช่าเชียงใหม่, รถเช่ากรุงเทพรายวัน, เช่ารถกรุงเทพขับเอง, เช่ารถภูเก็ตขับเอง, เช่ารถเชียงใหม่ขับเอง, โปรโมชั่นรถเช่า, รถเช่ากรุงเทพรายเดือน, โปรโมชั่นรถเช่ารายเดือน, กิ่งแก้ว, ลาดกระบัง, บางนา, อ่อนนุช, Rentacarphuket, Rentacarthailand, Rentacarcnx, Rentacarchiangmai, Rentacarbangkok, Rentacardonmueang, carrentalphuket, carrentalthailand, carrentalchiangmai, carrentalbangkok, carrentaldonmueang, carrentalcnx, thaicarrent, suvarnabhumi')

@section('content')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  },
  "headline": "{{ $data['content']->content_title }}",
  "description": "{{ strip_tags($data['content']->content_desc) }}",
  "image": "{{ url('public/'.$data['content']->content_image) }}",  
  "author": {
    "@type": "Organization",
    "name": "LuvDrive"
  },
  "publisher": {
    "@type": "Organization",
    "name": "LuvDrive",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ url('public/assets/images/favicon-luvdrive.png') }}"
    }
  },
  "datePublished": "{{ $data['content']->add_datetime }}",
  "dateModified": "{{ $data['content']->update_datetime }}"
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "{{ $data['content']->content_title }}",
  "image": "{{ url('public/'.$data['content']->content_image) }}",
  "url": "{{ url()->current() }}",
  "telephone": "+66-84-515-3939",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "{{ $data['content']->address }}",
    "addressLocality": "{{ $data['content']->locality }}",
    "addressRegion": "{{ $data['content']->province }}",
    "postalCode": "{{ $data['content']->postcode }}",
    "addressCountry": "TH"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "{{ $data['content']->latitude }}",
    "longitude": "{{ $data['content']->longitude }}"
  },
  "openingHours": "Mon-Sun 06:00-22:00",
  "priceRange": "฿฿"
}
</script>
<section class="container {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'':'mt-5 mb-4 pt-3' }}">
    <div class="col-12 {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'mt-5 px-0 box-shadow-gray':'mt-4 px-0' }}">
        <h4 class="mb-3 font-weight-500 text-orange d-block d-md-none d-xl-none d-lg-none"><a href="{{ url('luvdrive-guide/'.app()->getLocale()) }}"><i class="fa-solid fa-circle-arrow-left fontsize18"></i> ย้อนกลับ</a></h4>
        <img src="{{ url('public/'.$data['content']->content_image) }}" class="w-100 rounded-top" title="{{ $data['content']->content_title }}">
        <div class="col-12 {{ ((new \Jenssegers\Agent\Agent())->isDesktop())?'mt-4 p-4':'mt-3 px-0' }}">
            <h3 class="text-orange break-border-bottom">{{ $data['content']->content_title }}</h3>
            <div class="my-3">@php echo json_decode($data['content']->content) @endphp</div>
        </div>
    </div>
</section>
@endsection