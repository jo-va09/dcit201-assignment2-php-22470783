# dcit201-assignment2-ph--22470783-
// Name: Kingsley Bsaoah Sarpong | Student ID: 22470783

Difference between private and readonly
private means a property can only be accessed within the class where it is declared.
readonly means a property can be initialized once and cannot be reassigned afterwards.
Why is studentId public readonly?
The student ID is public so other parts of the program can read it directly. It is readonly because a student's ID must not change after the record has been created.
Why is scores private?
Scores are private to protect students' academic records. This prevents external code from changing scores directly. All scores must pass through the addScore() method, which checks their validity before storing them.