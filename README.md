# dcit201-assignment2-ph--22470783-
// Name: Kingsley Bsaoah Sarpong | Student ID: 22470783

Difference between private and readonly
private means a property can only be accessed within the class where it is declared.
readonly means a property can be initialized once and cannot be reassigned afterwards.
Why is studentId public readonly?
The student ID is public so other parts of the program can read it directly. It is readonly because a student's ID must not change after the record has been created.
Why is scores private?
Scores are private to protect students' academic records. This prevents external code from changing scores directly. All scores must pass through the addScore() method, which checks their validity before storing them.

q2-inheritance

A. Why can SmartPhone use $this->name but not $this->sku?
The $name property is protected. Protected properties can be accessed within the class where they are declared and by its subclasses.
The $sku property is private. Private properties can only be accessed directly inside the class where they are declared.
Therefore, SmartPhone can access $name but cannot directly access $sku. It must use the inherited getSku() method.

B. What happens when you try to override getSku() in FoodItem?
The getSku() method in Product is declared final.
In PHP, a final method cannot be overridden by a child class.
If we try to redefine getSku() in FoodItem, PHP produces an error similar to:

public function getSku(): string
{
    return "test";
}
This prevents subclasses from changing the implementation of that method.