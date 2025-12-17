@extends('frontend.layouts.app')

@section('title', 'Sapphire International School | Program for Panchkosh')
@section('meta_description', 'Program for Panchkosh at Sapphire International School')

@php
    $page = $page->content;


    // Prepare banner data from JSON
    $bannerTitle = $page['panchakosh_banner']['title'] ?? 'Program for Panchkosh';
    $bannerImage = $page['panchakosh_banner']['image'] ?? '';
    $parts = preg_split('/\s+/', $bannerTitle, 4);

    $firstPart  = implode(' ', array_slice($parts, 0, 2)); // first two words
    $secondPart = implode(' ', array_slice($parts, 2)); // remaining words

    // Get Panchkosh table data
    $tableData = $page['panchkosh_table'] ?? [];
    $tableHeading = $tableData['heading'] ?? 'The Panchkosh Concept';
    $tableDescription = $tableData['description'] ?? '';
    $tableRows = $tableData['rows'] ?? [];

    // Fix the last row data issue if it exists
    if (count($tableRows) >= 5 && isset($tableRows[4]['panchkosh']) && $tableRows[4]['panchkosh'] === 'Annamaya Kosha (Physical Sheath)') {
        $tableRows[4]['panchkosh'] = 'Anandamaya Kosha (Spiritual Sheath)';
        $tableRows[4]['core_value'] = 'Inner Joy & Fulfillment';
    }

    // Get content box data
    $contentBox = $page['panchkosh_content_box'] ?? [];
    $contentBoxHeading = $contentBox['heading'] ?? '';
    $contentBoxDescription = $contentBox['description'] ?? '';

    // Get detailed content sections
    $contentSections = $page['panchkosh_content_box_new'] ?? [];
@endphp

@section('content')
    <!-- Banner Section -->
    <div class="main__banner main__inner__wrapp">
        <div class="image__box">
            <img src="{{ asset('storage') .'/'. $bannerImage }}" alt="{{ $bannerTitle }}" />
        </div>
        <div class="bannre__content">
            <div class="container container__large">
                <div class="bannre__content__inner__wrapp">
                    <div class="content__wrap">
                        <h2 class="f__h2__small">{{ $firstPart }}</h2>
                        <h1 class="f__h1">{{ $secondPart }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb Section -->
    <div class="breadcrumb__warp">
        <div class="container container__large">
            <ul>
                <li><a href="#">Student Life</a></li>
                <li>{{ $bannerTitle }}</li>
            </ul>
        </div>
    </div>

    <div class="body__container spacing__bottom__80">
         <div class="container container__large">
            <div class="two__col__wrapp aligned__start spacing__margin__64 global__sidebar__direction">

                @include('frontend.components.sidebar', ['items' => $page_menus, 'activeItem' => 'Program for Panchkosh'])

               <div class="inner__wrapp">
                  <h2 class="f__h2">{{ $tableHeading }}</h2>
                  <div class="spacing__12">{!! $tableDescription !!}</div>

                  <div class="spacing__32">
                     <table class="rwd-table">
                        <thead>
                           <tr>
                              <th>Panchkosha</th>
                              <th>Core Value</th>
                              <th>Integration in Curriculum (Examples)</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach($tableRows as $index => $row)
                           <tr>
                              <td>
                                 {{ $row['panchkosh'] ?? '' }}
                              </td>
                              <td>
                                 {{ $row['core_value'] ?? '' }}
                              </td>
                              <td>
                                 @if(isset($row['integration']) && is_array($row['integration']))
                                 <ul>
                                    @foreach($row['integration'] as $item)
                                    <li>{{ $item }}</li>
                                    @endforeach
                                 </ul>
                                 @elseif(isset($row['integration']))
                                 {{ $row['integration'] }}
                                 @endif
                              </td>
                           </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>

                  @if($contentBoxHeading)
                  <h2 class="f__h2 spacing__80">{{ $contentBoxHeading }}</h2>
                  @endif

                  @if($contentBoxDescription)
                  <div class="spacing__24">{!! $contentBoxDescription !!}</div>
                  @endif

                  {{-- Dynamic Content Sections --}}
                  @foreach($contentSections as $key => $section)
                     @if($key !== '6' && is_numeric($key) && $key <= 5) {{-- Only process sections 1-5 --}}
                        @php
                           $isOdd = $key % 2 == 1; // First section (1) should have background
                           $counter = str_pad($key, 2, '0', STR_PAD_LEFT);
                        @endphp

                        @if($isOdd)
                        {{-- Odd sections with background (1, 3, 5) --}}
                        <div class="bg__content__wrapp full__wid__bg corner__radious__left__top corner__radious__left__bottom spacing__margin__{{ $key == '1' ? '48' : '80' }} padding__40__wo__right__side">
                           <div class="content__with__bg__color full__wid__bg"></div>
                           <div class="two__col__wrap">
                              <div class="smal__img__box">
                                 @if(isset($section['image']))
                                 <img src="{{ asset('storage') .'/'. $section['image'] }}" alt="{{ $section['title'] ?? '' }}">
                                 @else
                                 <img src="assets/images/school-bus.png" alt="">
                                 @endif
                              </div>
                              <div class="content__wid__700">
                                 <div class="counter__header">
                                    <h4 class="f__h3__large">{{ $counter }}</h4>
                                    <h3 class="f__h3__large">{{ $section['title'] ?? '' }}</h3>
                                 </div>
                                 @if(isset($section['description']))
                                 <div class="spacing__24">{!! $section['description'] !!}</div>
                                 @endif
                                 @if(isset($section['points_title']))
                                 <p class="f__h3 spacing__24"><strong>What We Offer:</strong></p>
                                 @endif
                                 @if(isset($section['points']) && is_array($section['points']))
                                 <div class="programs__wrap spacing__16">
                                    <ul class="experiment__list">
                                       @foreach($section['points'] as $index => $point)
                                          @if($index < 5) {{-- Only show first 5 points as list items --}}
                                          <li>{{ $point }}</li>
                                          @endif
                                       @endforeach
                                    </ul>
                                 </div>
                                 @if(count($section['points']) > 5)
                                 <p class="font__000">{{ $section['points'][5] ?? '' }}</p>
                                 @endif
                                 @endif
                              </div>
                           </div>
                        </div>
                        @else
                        {{-- Even sections without background (2, 4) --}}
                        <div class="two__col__wrap flex__dir__row__rev align__center spacing__80">
                           <div class="smal__img__box">
                              @if(isset($section['image']))
                              <img src="{{ asset('storage') .'/'. $section['image'] }}" alt="{{ $section['title'] ?? '' }}">
                              @else
                              <img src="assets/images/panchkosh-3.png" alt="">
                              @endif
                           </div>
                           <div class="content__wid__710">
                              <div class="counter__header">
                                 <h4 class="f__h3__large">{{ $counter }}</h4>
                                 <h3 class="f__h3__large">{{ $section['title'] ?? '' }}</h3>
                              </div>
                              @if(isset($section['description']))
                              <div class="spacing__24">{!! $section['description'] !!}</div>
                              @endif
                              @if(isset($section['points_title']))
                              <p class="f__h3 spacing__24"><strong>What We Offer:</strong></p>
                              @endif
                              @if(isset($section['points']) && is_array($section['points']))
                              <div class="programs__wrap spacing__16">
                                 <ul class="experiment__list">
                                    @foreach($section['points'] as $index => $point)
                                       @if($index < 4) {{-- Only show first 4 points as list items --}}
                                       <li>{{ $point }}</li>
                                       @endif
                                    @endforeach
                                 </ul>
                              </div>
                              @if(count($section['points']) > 4)
                              <p class="font__000">{{ $section['points'][4] ?? '' }}</p>
                              @endif
                              @endif
                           </div>
                        </div>
                        @endif
                     @endif
                  @endforeach

                  {{-- Final section (section 6) --}}
                  @if(isset($contentSections['6']))
                  <div class="two__col__wrap flex__dir__row__rev align__center spacing__80">
                     <div class="content__wid__520">
                        <div class="mdl__height__image__box">
                           @if(isset($contentSections['6']['image']))
                           <img src="{{ asset('storage') .'/'. $contentSections['6']['image'] }}" alt="">
                           @else
                           <img src="assets/images/panchkosh-1.png" alt="">
                           @endif
                        </div>
                     </div>
                     <div class="content__wid__620">
                        @if(isset($contentSections['6']['description']))
                        <div>{!! $contentSections['6']['description'] !!}</div>
                        @endif
                     </div>
                  </div>
                  @endif

               </div>
            </div>
         </div>
      </div>

@endsection
