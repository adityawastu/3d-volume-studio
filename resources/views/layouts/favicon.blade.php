@if ($studioLogoUrl)
  <link rel="icon" type="image/png" sizes="256x256" href="{{ $studioLogoUrl }}" />
@else
  <link
    rel="icon"
    type="image/svg+xml"
    href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%234f46e5'/%3E%3Cpath d='m16 7 8 4v10l-8 4-8-4V11l8-4Zm-8 4 8 4 8-4m-8 4v10' fill='none' stroke='white' stroke-width='1.8' stroke-linejoin='round'/%3E%3C/svg%3E"
  />
@endif
