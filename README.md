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

q3-polymorphism

A. How does checkout() give a different result for each object although its code never changes?
This happens because of polymorphism.
Polymorphism allows different classes to implement the same interface while providing their own implementations of its methods.
In this assignment, all four payment classes implement the PaymentMethod interface.
Each class provides its own version of getName() and getFee().
When the checkout() function receives a payment object, PHP automatically calls the methods belonging to that particular object.
For example:
Mobile Money calculates a 1% fee.
Card Payment calculates a 2.5% fee.
Cash Payment returns zero fee.
Bank Transfer returns a fixed fee of GH₵3.50.
Therefore, one checkout function can process all four payment methods without changing its code.
B. What would you need to add to support a new payment type such as a gift voucher?
To support a gift voucher, we would create a new class called GiftVoucher that implements the PaymentMethod interface.
The new class would provide its own implementations of:
getName()
getFee()
For example, a gift voucher could have no transaction fee.
We would only need to add the new class and create its object when needed.
We would not need to modify:
The existing MobileMoney class.
The existing CardPayment class.
The existing CashPayment class.
The existing BankTransfer class.
The checkout() function.
This demonstrates the flexibility and extensibility of polymorphism.

q4-abstraction

A. Why is export() final while formatHeader() and formatRow() are abstract?
The export() method is declared final because the main exporting process should remain the same for all exporters.
It ensures that every exporter follows the same steps:
Generate the header.
Generate the rows.
Generate the footer.
The formatHeader() and formatRow() methods are abstract because different exporters need different formatting.
For example:
CsvExporter separates values using commas.
MarkdownExporter uses Markdown headings and tables.
Therefore, the main exporting process remains unchanged, but the formatting can differ.

B. Compare the roles of the interface, abstract class and trait.
Feature Role in this assignment
Interface Defines the methods every exporter must provide.
Abstract class Provides the common exporting process and requires subclasses to implement formatting methods.
Trait Provides reusable timestamp functionality through the stamp() method.

C. Why can't ReportExporter be instantiated?
ReportExporter is an abstract class.
Abstract classes are designed to serve as parent classes for other classes.
They can contain both completed methods and abstract methods.
Since ReportExporter contains abstract formatting methods, PHP does not allow us to create an object directly from it.