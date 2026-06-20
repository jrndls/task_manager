<?php
// 1. THE BLUEPRINT (Class)
class House
{

    // 2. PROPERTIES (Variables describing the appearance of the Object)
    public string $color;
    public float $width;
    public float $height;
    public string $floorTiles;

    // The constructor sets up the initial appearance when a house is built
    public function __construct(string $color, float $width, float $height, string $floorTiles)
    {
        $this->color = $color;
        $this->width = $width;
        $this->height = $height;
        $this->floorTiles = $floorTiles;
    }

    // 3. METHODS (Actions performed on the Object)

    // Method to change the house color
    public function changeColor(string $newColor)
    {
        echo "<br>Painting the house from " . $this->color . " to " . $newColor . "...\n";
        $this->color = $newColor;
    }

    // Method to display the house specifications
    public function displayDetails()
    {
        echo "<br>House Details:\n";
        echo "<br>  - Color: " . $this->color . "\n";
        echo "<br>  - Size: " . $this->width . "m x " . $this->height . "m\n";
        echo "<br>  - Floor Type: " . $this->floorTiles . "\n";
        echo "<br>-----------------------------------------\n";
    }
}

// 4. CREATING MY HOUSE FROM THE BLUEPRINT (Object 1)
$myHouse = new House("Blue", 12.5, 6.0, "Polished Ceramic");

// CREATING A NEIGHBOR'S HOUSE FROM THE SAME BLUEPRINT (Object 2)
$neighborsHouse = new House("White", 15.0, 7.5, "Classic Marble");

// Show the starting state of both unique houses
echo "<br>=== INITIAL HOUSES BUILT ===\n";
$myHouse->displayDetails();
$neighborsHouse->displayDetails();

// 5. CHANGING THE COLOR WHEN YOU NEED TO CHANGE IT (Triggering a Method)
echo "<br>=== TIME FOR RENO! ===\n";
$myHouse->changeColor("Bright Yellow");

// Show the updated state of both houses
echo "<br>\n=== FINAL STATES ===\n";
$myHouse->displayDetails();       // This house is now Yellow!
$neighborsHouse->displayDetails(); // This house stayed White!
?>
<?php
//simple php program syntax
echo "Hello World!";
//provides a way to output text to the browser

echo "Hello World!";
$age = 57;
var_dump($age);
echo $age;
$proceed = TRUE;
var_dump($proceed);
$cm_inch = 2.54;
var_dump($cm_inch);

$cars = array("Volvo", "BMW", "Toyota");
var_dump($cars);

class Car
{
    public $model;
    public function __construct()
    {
        $this->model = "VW";
    }
}
// create an object
$herbie = new Car();

// show object properties
echo $herbie->model;
$num1 = 54;
$num1 = NULL;
var_dump($num1);

//Web form elements using If Else Statement
?>

