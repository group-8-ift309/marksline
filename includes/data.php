<?php
// Fallback listings (same data as sql/database.sql) used when MySQL is unavailable.
function fallback_properties(): array {
    return [
        ['id'=>1,'title'=>'3-Bedroom Bungalow','type'=>'House','listing_type'=>'Sale','location'=>'Oke-Mosan, Abeokuta','price'=>38000000,'bedrooms'=>3,'bathrooms'=>3,'size_sqm'=>420,'image'=>'p1.svg','alt'=>'Single-storey bungalow with a red roof and a front gate','description'=>'A quiet, fenced bungalow with a tiled interior, a boys quarters and a borehole.'],
        ['id'=>2,'title'=>'4-Bedroom Duplex','type'=>'House','listing_type'=>'Sale','location'=>'Onikolobo, Abeokuta','price'=>72000000,'bedrooms'=>4,'bathrooms'=>5,'size_sqm'=>600,'image'=>'p2.svg','alt'=>'Two-storey semi-detached duplex with a dark flat roof','description'=>'Spacious duplex with a large living room, a fitted kitchen and a covered parking space for three cars.'],
        ['id'=>3,'title'=>'2-Bedroom Flat','type'=>'Apartment','listing_type'=>'Rent','location'=>'Kuto, Abeokuta','price'=>900000,'bedrooms'=>2,'bathrooms'=>2,'size_sqm'=>110,'image'=>'p3.svg','alt'=>'Four-storey apartment block with rows of windows','description'=>'Bright flat on the second floor of a gated block. Rent is per year. Water and security included.'],
        ['id'=>4,'title'=>'Residential Land, 600 sqm','type'=>'Land','listing_type'=>'Sale','location'=>'Alabata Road, Abeokuta','price'=>6500000,'bedrooms'=>0,'bathrooms'=>0,'size_sqm'=>600,'image'=>'p4.svg','alt'=>'Fenced plot of land with a for sale sign','description'=>'Dry, flat plot with a survey plan and a Governor\'s consent in progress. Close to the main road.'],
        ['id'=>5,'title'=>'Shop Space on a Busy Road','type'=>'Commercial','listing_type'=>'Rent','location'=>'Lafenwa, Abeokuta','price'=>1500000,'bedrooms'=>0,'bathrooms'=>1,'size_sqm'=>80,'image'=>'p5.svg','alt'=>'Row of shops with a gold awning and glass fronts','description'=>'Ground-floor shop with a glass front, a store room and a toilet. Rent is per year.'],
        ['id'=>6,'title'=>'3-Bedroom Terrace','type'=>'House','listing_type'=>'Rent','location'=>'Idi-Aba, Abeokuta','price'=>1800000,'bedrooms'=>3,'bathrooms'=>3,'size_sqm'=>240,'image'=>'p6.svg','alt'=>'Terraced house with a green roof and a red front door','description'=>'Clean terrace with a small garden, prepaid meter and a quiet street. Rent is per year.'],
    ];
}
