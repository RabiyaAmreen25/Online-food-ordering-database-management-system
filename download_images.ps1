$dishes = @{
    "spring_rolls.jpg" = "springrolls";
    "tomato_soup.jpg" = "tomatosoup";
    "chicken_wings.jpg" = "chickenwings";
    "biryani.jpg" = "biryani";
    "paneer.jpg" = "curry";
    "dal_makhani.jpg" = "lentils";
    "naan.jpg" = "naan";
    "burger.jpg" = "cheeseburger";
    "fries.jpg" = "frenchfries";
    "wrap.jpg" = "shawarma";
    "lassi.jpg" = "drink";
    "chai.jpg" = "tea";
    "cold_coffee.jpg" = "icedcoffee";
    "gulab_jamun.jpg" = "dessert";
    "brownie.jpg" = "brownie"
}

foreach ($key in $dishes.Keys) {
    $word = $dishes[$key]
    $url = "https://loremflickr.com/600/400/$word,food/all"
    Invoke-WebRequest -Uri $url -OutFile "C:\xampp\htdocs\FoodOrderingSystem\images\food\$key"
    Copy-Item "C:\xampp\htdocs\FoodOrderingSystem\images\food\$key" "c:\Users\smile\OneDrive\DBMS\FoodOrderingSystem\images\food\$key" -Force
    Write-Host "Downloaded $key"
}
