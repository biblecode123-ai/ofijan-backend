<?php
// Scratch generator to parse and build database/seeders/Academic/ComputerScienceModelExitExamSeeder.php

$rawQuestions = <<<'EOD'
1. What are the values of A, B, C and D after executing the following C++ code fragment?

text
A=5,B=9;
C = ++A - B;
D = C + B--;
cout<<A<<B<<C<<D;
A. 5,9,-4,0
B. 6,8,-3,6
C. 6,9,-3,5
D. 8,6,-3,6
Correct Answer: B. 6,8,-3,6
Explanation: ++A makes A=6; C=6-9=-3; D=-3+9=6; then B-- makes B=8.
Bloom Level: Apply

2. What will be the value of count and sum if a user provides 7.2 as the value of x in the below given C++ code?

text
float sum = 3;
float count = 0;
if (x<6.0)
sum = sum + x;
count = (count += 1) * sum;
A. 0,10.2
B. 10.2,10.2
C. 0,3
D. None of the above
Correct Answer: C. 0,3 (assuming both statements are inside the if)
Explanation: x=7.2 is not <6.0, so the if body is skipped; sum remains 3 and count remains 0. If the count line is outside the if, the answer would be D.
Bloom Level: Apply

3. How many times the message "Hello" will be displayed on the screen if the values of j = 2, k = 5, m = 6 and n = 9?

text
while (j<k)
while (m<n)
cout<<"Hello";
m = m + 1;
j=j+1;
A. 0
B. 6
C. 3
D. 9
Correct Answer: C. 3
Explanation: Inner loop runs 3 times (m=6,7,8) during first outer iteration; later inner condition false.
Bloom Level: Apply

4. Consider the below given C++ code and answer the below question.

text
int x = 3;
int num[5] = {4,12,5,7};
int *t, *v;
t = &x;
v = num + 2;
What does cout<<*t; print?
A. The address of x
B. 3
C. 7
D. None of the above
Correct Answer: B. 3
Explanation: t points to x, so *t is 3.
Bloom Level: Apply

5. What will be the output of the code below?

text
struct Person { int age; string name; };
int main() {
 Person p1{25, "Sami"};
 Person p2 = p1;
 p2.age = 30;
 cout<<p1.age << " " <<p2.age<<endl;
 return 0;
}
A. 25 25
B. 25 30
C. 30 30
D. Compilation error
E. None of the above
Correct Answer: B. 25 30
Explanation: Struct copy is by value, so changing p2 does not affect p1.
Bloom Level: Apply

6. What will be the output of the below given code?

text
enum Months { Jan=1, Feb, Mar, Apr, May, Jun, Jul, Aug, Sep, Oct, Nov, Dec }
int main(){
 Months mon;
 for(mon = Jan; mon < Dec; mon = (Months)(mon+1))
 mon = (Months)(mon + 1);
 cout<<mon<<"";
 return 0;
}
A. Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec
B. 1 2 3 4 5 6 7 8 9 10 11 12
C. 12
D. 13
E. None of the above
Correct Answer: D. 13
Explanation: Both the for-increment and body increment increase mon, so it jumps by 2 until it exceeds Dec.
Bloom Level: Apply

7. Given that the file output stream variable, named fileout, has been defined and opened for output, which of the following will return the current position of the file pointer?
A. fileout.tellg()
B. fileout.tellp()
C. fileout.seekg()
D. fileout.seekp()
E. None of the above
Correct Answer: B. fileout.tellp()
Explanation: tellp() returns the output (put) pointer position.
Bloom Level: Remember

Database Systems
8. What is the primary purpose of concurrency control protocols?
A. To increase transaction speed
B. To guarantee serializability
C. To reduce data redundancy
D. To enhance data security
Correct Answer: B. To guarantee serializability
Explanation: Concurrency control ensures concurrent transactions produce a serializable schedule.
Bloom Level: Understand

9. In the context of concurrency control, what is a deadlock?
A. A situation where two or more transactions are waiting for each other to release locks
B. A situation where a transaction is unable to acquire a lock because of its busy nature
C. A situation where a transaction is rolled back due to a conflict
D. A situation where a transaction is committed successfully but rolled back
Correct Answer: A
Explanation: Deadlock is a circular wait among transactions for locks.
Bloom Level: Remember

10. If A1 wants to grant A2 the privilege to insert and delete rows in the EMPLOYEE and DEPARTMENT relations without allowing A2 to propagate these privileges, what command should A1 issue?
A. GRANT INSERT, DELETE ON EMPLOYEE, DEPARTMENT TO A2 WITH GRANT OPTION.
B. GRANT INSERT, DELETE ON EMPLOYEE, DEPARTMENT TO A2;
C. GRANT SELECT ON EMPLOYEE, DEPARTMENT TO A2 WITH REVOKE OPTION;
D. GRANT UPDATE ON EMPLOYEE, DEPARTMENT TO A2 WITH ALLOW OPTION;
Correct Answer: B
Explanation: Without WITH GRANT OPTION, A2 cannot propagate the privileges.
Bloom Level: Apply

11. Which of the following statements about database recovery strategies is correct?
A. The "Force" strategy simplifies recovery by ensuring that all cache updates are immediately flushed to disk when a transaction commits.
B. The "No-Steal" strategy allows cache to be flushed before transaction commits, reducing memory needs but leading to complex recovery.
C. The "Steal" strategy maintains data integrity by ensuring that cache cannot be flushed before transaction commit.
D. The "No-Force" strategy reduces I/O cost by allowing updated pages of a committed transaction to remain in the buffer when another transaction needs to update them.
Correct Answer: A
Explanation: Force writes updated pages at commit, simplifying recovery.
Bloom Level: Understand

12. What is the impact of larger data item size (coarse granularity) on concurrency?
A. It increases the degree of concurrency permitted
B. It eliminates the need for locks
C. It reduces the degree of concurrency permitted
D. It has no impact on concurrency
Correct Answer: C
Explanation: Coarse granularity locks more data, reducing concurrency.
Bloom Level: Remember

13. What must be obtained before performing a deletion operation on an existing data item?
A. Shared lock
B. Intention lock
C. Write lock
D. Read lock
Correct Answer: C. Write lock
Explanation: Deletion modifies data, so an exclusive/write lock is required.
Bloom Level: Remember

14. Which type of backup copies only the data that has changed since the last backup?
A. Full Backup
B. Incremental Backup
C. Differential Backup
D. Snapshot Backup
Correct Answer: B. Incremental Backup
Explanation: Incremental backup copies changes since the last backup.
Bloom Level: Remember

15. What is the primary purpose of database recovery?
A. To increase transaction speed and performance
B. To reduce data redundancy and save storage
C. To enhance data security and prevent failure
D. To bring the database into the last consistent state
Correct Answer: D
Explanation: Recovery restores the database to a consistent state after failure.
Bloom Level: Understand

16. What is the primary notion of Role-Based Access Control (RBAC)?
A. Permissions are associated with individual users, and roles created per user
B. Permissions are associated with roles, and users are assigned to appropriate roles.
C. Permissions are granted based on user requests and administrative approvals
D. Permissions are automatically assigned by the system for each user
Correct Answer: B
Explanation: RBAC assigns permissions to roles, then users to roles.
Bloom Level: Remember

17. Which principle of data integrity states that all data must be recorded at the time an action is performed, not retroactively?
A. Contemporaneous
B. Attributable
C. Legible
D. Original
Correct Answer: A. Contemporaneous
Explanation: Contemporaneous means recorded at the time of the action.
Bloom Level: Remember

18. If the owner account A revokes the privilege granted to B, what happens to the privileges that B propagated based on that privilege?
A. They remain active.
B. They are automatically revoked by the system.
C. They are transferred to another account.
D. They are converted to read-only privileges.
Correct Answer: B
Explanation: Revoking a privilege cascades to privileges granted based on it.
Bloom Level: Understand

19. In nested transactions, what is the purpose of using savepoints?
A. To encrypt data during transmission
B. To create roll back points in case of error
C. To compress data to save storage space
D. To duplicate data for backup purposes
Correct Answer: B
Explanation: Savepoints allow partial rollback in nested transactions.
Bloom Level: Remember

20. Which feature is unique to object-oriented databases compared to relational databases?
A. Use SQL for data querying.
B. Ability to handle large amounts of data.
C. Storing data in objects and classes.
D. Organizing data into rows and columns.
Correct Answer: C
Explanation: OODBs store objects and classes; relational stores tables.
Bloom Level: Understand

21. What is a key advantage of relational databases over object-oriented databases?
A. Simple and widespread SQL use.
B. Compatibility with NoSQL.
C. Supports complex data types.
D. Handles hierarchical data.
Correct Answer: A
Explanation: Relational databases have widespread SQL support.
Bloom Level: Understand

22. Which of the following will work if you want to create a table which looks like the following?
Row 1: 12, -9, 8
Row 2: 7, 14
Row 3: -32, -1, 0
A. double[][] table = {12,-9,8,7,14,-32,-1,0};
B. double[][] table = {{12,-9,8},{7,14,0},{-32,-1,0}};
C. double[][] table = {{12,-9,8}{7,14}{-32,-1,0}};
D. double[][] table = {{12,-9,8},{7,14},{-32,-1,0}};
Correct Answer: D
Explanation: The table has rows of lengths 3, 2, 3, matching a jagged array.
Bloom Level: Apply

23. Which of the following is a good candidate to be static?
A. The PI field of a circle class
B. A method that displays the salary of an Employee class
C. A method that calculates the hypotenuse of a right-angle triangle class
D. A name field of a Student class
E. All except B
Correct Answer: A
Explanation: PI is a constant shared by all instances.
Bloom Level: Understand

24. Here is the general syntax for method definition:
accessModifier returnType methodName(parameterList) { Java statements return returnValue; }
What is true for the accessModifier?
A. It must always be private or public.
B. It can be omitted, but if not omitted it must be private or public.
C. It can be omitted, but if not omitted there are several choices, including private and public.
D. The access modifier must agree with the type of the return value.
E. All of the above
Correct Answer: C
Explanation: Access modifiers can be omitted; if present, choices include private, public, protected, and package-private.
Bloom Level: Understand

25. What is the output of the following Java code?

text
class FinalExam{ int num1; public FinalExam() { num1 = 4; } void display() { System.out.println(num1); } }
class Final1 extends FinalExam{ int num=3; public Final1() { this(5); num1 = num; } public Final1(int num) { this.num = num * num; } }
public class Main{ public static void main(String[] args){ Final1 f = new Final1(); f.display(); } }
A. 4
B. 25
C. 12
D. 20
Correct Answer: B. 25 (assuming final1 is corrected to Final1)
Explanation: this(5) sets num=25; then num1=num=25.
Bloom Level: Analyze

26. Which one of the following is important to implement dynamic Polymorphism?
A. Polymorphic variable
B. Method overriding
C. Inheritance
D. All of the above
Correct Answer: D. All of the above
Explanation: Dynamic polymorphism requires inheritance, overriding, and a polymorphic reference.
Bloom Level: Understand

27. What must a non-abstract child do about an abstract method in its parent class?
A. A child must override an abstract method inherited from its parent by defining a method with the same signature and same return type
B. A child must define an additional method similar to the one inherited from its parent by defining a method with the same signature and different return type.
C. A child must not define any method with the same signature as the parent's abstract method.
D. A non-abstract child must define an abstract method with the same signature and same return type as the parent's abstract method.
E. All of the above
Correct Answer: A
Explanation: Non-abstract subclasses must implement inherited abstract methods.
Bloom Level: Understand

28. Which of the following is true?
A. A child class can extend a parent or implement an interface, but not do both.
B. A child class can extend just one parent and can implement just one interface.
C. A child class can extend just one parent and can implement zero or more interfaces.
D. A child class can extend zero or more parents, and can implement zero or more interfaces.
Correct Answer: C
Explanation: Java allows single class inheritance and multiple interface implementation.
Bloom Level: Remember

Computer Organization and Architecture
29. Which of the following best describes the relationship between CPU involvement in programmed I/O, interrupt-driven I/O, and direct memory access (DMA)?
A. Programmed I/O wastes CPU cycles, interrupt-driven I/O allows the CPU to perform other tasks until an interrupt occurs, and DMA minimizes CPU involvement.
B. Programmed I/O and interrupt-driven I/O use the same CPU time, and DMA adds extra CPU overhead.
C. Interrupt-driven I/O wastes more CPU time than programmed I/O, and DMA wastes the most.
D. All three methods require identical CPU effort during data transfer.
Correct Answer: A
Explanation: Programmed I/O busy-waits; interrupt-driven frees CPU; DMA minimizes CPU involvement.
Bloom Level: Understand

30. A peripheral device uses memory-mapped I/O in a system. Which statement is true about memory-mapped I/O vs. port-mapped I/O?
A. Memory-mapped I/O uses the same address space as regular memory and uses standard load/store instructions, whereas port-mapped I/O uses separate I/O instructions and address space.
B. Port-mapped I/O uses the general memory space and ordinary instructions, while memory-mapped I/O requires special I/O instructions.
C. In memory-mapped I/O, I/O devices have a separate "I/O pin" on the bus, which is not needed in port-mapped I/O.
D. Memory-mapped I/O cannot use DMA transfers, while port-mapped I/O can.
E. None of the above
Correct Answer: A
Explanation: Memory-mapped I/O shares the memory address space; port-mapped uses a separate I/O address space.
Bloom Level: Understand

31. Which technique allows an I/O device to transfer a block of data to memory without continuous CPU intervention?
A. Programmed I/O with busy-waiting
B. Interrupt-driven I/O
C. Direct Memory Access (DMA)
D. Polling in a loop
Correct Answer: C. Direct Memory Access (DMA)
Explanation: DMA transfers data directly between device and memory.
Bloom Level: Remember

32. Which statement about RISC versus CISC architectures is generally true?
A. RISC has many complex instructions; CISC has few simple instructions.
B. RISC executes one instruction per cycle; CISC executes one instruction per clock cycle.
C. RISC uses a fixed instruction length and simple decoding, while CISC has variable-length instructions and more addressing modes.
D. RISC requires microcode; CISC does not.
Correct Answer: C
Explanation: RISC emphasizes simple, fixed-length instructions; CISC uses complex, variable-length instructions.
Bloom Level: Understand

33. What is the main purpose of cache memory in the computer hardware structure?
A. To permanently store user files.
B. To buffer data transfers to a printer.
C. To provide faster access to frequently used data between CPU and main memory.
D. To store BIOS settings.
Correct Answer: C
Explanation: Cache reduces average memory access time.
Bloom Level: Remember

34. What is the correct sequence of micro-operations for the fetch phase of an instruction cycle?
A. PC→MAR Read; MDR→IR; PC←PC+1
B. PC→IR; PC←PC-1; IR→MAR
C. IR→MDR; MDR→PC; MAR←PC+1
D. MAR→PC; PC→IR; MDR←PC+1
Correct Answer: A
Explanation: Fetch: PC to MAR, read memory, MDR to IR, increment PC.
Bloom Level: Remember

35. In an arithmetic instruction like ADD R1, R2, R3, which registers and operations are involved?
A. R2←R1 + R3 is performed by the Control Unit.
B. R1←R2 + R3 is performed by the ALU using R2 and R3 as inputs and storing result in R1.
C. Memory is read from address R1 and R2, then written to R3.
D. The instruction is moved to stack memory.
Correct Answer: B
Explanation: ALU computes R2+R3 and stores in R1.
Bloom Level: Understand

36. What is the maximum number of IP addresses that can be assigned to hosts on a local subnet that uses the 255.255.255.224 subnet mask?
A. 14
B. 15
C. 30
D. 62
Correct Answer: C. 30
Explanation: /27 gives 5 host bits: 2^5 - 2 = 30.
Bloom Level: Apply

37. Which one of the following is incorrect about Physical Layer?
A. It interacts with the transmission media, the physical part of the network that connects network components together.
B. It decides on the number of logical channels for transporting data coming from different sources.
C. It creates a signal that represents this stream of bits.
D. It decides on the directions of data flow.
E. None of the Above
Correct Answer: B
Explanation: Logical channel decisions are typically data link/network functions, not physical layer.
Bloom Level: Understand

38. Among the given alternatives which one of the following task is not done by data link layer?
A. Framing
B. Flow control
C. Channel coding
D. Error control
E. None of the Above
Correct Answer: C. Channel coding
Explanation: Channel coding is a physical layer function.
Bloom Level: Understand

39. Which of the following is valid IP host address given the network id 191.254.0.0 while using 11 bits for subnetting?
A. 191.254.0.32
B. 191.254.1.29
C. 191.254.1.64
D. 191.254.0.96
Correct Answer: B. 191.254.1.29
Explanation: /27 subnetting; .29 is a valid host in 191.254.1.0/27.
Bloom Level: Apply

40. Among the following what kind of transmission medium is most appropriate to carry data in a computer network that is exposed to electrical interferences?
A. Unshielded Twisted Pair cable
B. Optical Fiber cable
C. Coaxial cable
D. Microwave
E. Copper Cable
Correct Answer: B. Optical Fiber cable
Explanation: Fiber is immune to electromagnetic interference.
Bloom Level: Understand

41. Which one of the following is not true about class C?
A. Starting with 110 and 21 network number
B. Three bytes define the netid and one byte defines the hostid
C. Probably too small for many organizations
D. Two bytes define the netid and two bytes define the hostid
E. None
Correct Answer: D
Explanation: Class C uses 3 bytes for netid and 1 byte for hostid.
Bloom Level: Remember

42. Addis Ababa University has been assigned the class B network address 165.87.0.0. The organization needs to divide the network into eight subnets. What subnet mask should be applied to the network to provide the most hosts per subnet?
A. 255.255.192.0
B. 255.255.224.0
C. 255.255.240.0
D. 255.255.248.0
Correct Answer: B. 255.255.224.0
Explanation: 8 subnets require 3 subnet bits; /19 mask.
Bloom Level: Apply

Data Structures and Algorithm
43. What is an Abstract Data Type (ADT)?
A. A physical implementation of a data structure in memory
B. A mathematical model for data types defined by their behavior and operations
C. A programming language-specific data type
D. A hardware-based data storage mechanism
Correct Answer: B
Explanation: ADT specifies operations and behavior, not implementation.
Bloom Level: Remember

44. Inserting an item into the stack when stack is not full is called ______ operation, and deletion of an item from the stack when the stack is not empty is called ______.
A. Push, pop
B. Pop, push
C. Insert, delete
D. Delete, insert
Correct Answer: A. Push, pop
Explanation: Stack insert is push; delete is pop.
Bloom Level: Remember

45. ______ is a pile in which items are added at one end and removed from the other end.
A. Stack
B. Queue
C. List
D. None of the above
Correct Answer: B. Queue
Explanation: Queue adds at rear and removes from front.
Bloom Level: Remember

46. What is the time complexity of the following code snippet?

text
for (int i = 0; i < n; i++) {
  for (int j = 0; j < n; j++) {
    // Constant time operation
  }
}
A. O(n)
B. O(n log n)
C. O(n²)
D. O(n³)
Correct Answer: C. O(n²)
Explanation: Nested loops each run n times.
Bloom Level: Apply

47. What is the minimum number of nodes in a complete binary tree if the height of the tree is 3?
A. 12
B. 9
C. 8
D. 13
Correct Answer: C. 8
Explanation: Levels 0,1,2 full = 7 nodes; level 3 has at least 1 node.
Bloom Level: Understand

48. For the expression (7 - (4*5)) + (9 / 3) which of the following is its postfix representation?
A. *745 - 93 / +
B. 93 / + 745*
C. 745* - 93 / +
D. 74* + 593 / -
Correct Answer: C. 745* - 93 / +
Explanation: Postfix: 7 4 5 * - 9 3 / +.
Bloom Level: Apply

49. Which of the following is true?
A. A graph may contain no edges and many vertices
B. A graph may contain many edges and one vertex
C. A graph may contain no edges and no vertices
D. A graph may contain no vertices and many edges
Correct Answer: A
Explanation: A graph can have isolated vertices with no edges.
Bloom Level: Understand

50. What will the following JavaScript function return?

text
[1,2,3].map(num=>{ if(num%2===0) return; return num*2; });
A. [2,undefined,6]
B. [2,6]
C. [2,undefined,undefined]
D. [undefined,undefined,undefined]
Correct Answer: A. [2,undefined,6]
Explanation: 1→2, 2→undefined, 3→6.
Bloom Level: Apply

51. What does the following PHP code snippet do?

text
$stmt=$coon->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
A. Execute a static query
B. Fetch all users
C. Prevent SQL injection
D. It will cause an error
Correct Answer: C. Prevent SQL injection
Explanation: Prepared statements with bound parameters prevent SQL injection.
Bloom Level: Understand

52. What is the difference between visibility: hidden and display: none?
A. Both remove the element from the document flow
B. visibility: hidden hides the element and removes its space
C. display: none hides the element but keeps its space
D. visibility: hidden hides the element but keeps its space, while display: none removes it entirely
Correct Answer: D
Explanation: visibility:hidden keeps layout space; display:none removes it entirely.
Bloom Level: Understand

53. Which one of the following MySQL function is used to prevent XSS (Cross-Site Scripting)?
A. mysql_real_escape_string()
B. htmlspecialchars()
C. mysql_escape_string()
D. xss_escape()
Correct Answer: B. htmlspecialchars()
Explanation: htmlspecialchars() escapes HTML output to prevent XSS.
Bloom Level: Understand

54. One of the following statements is true about let, const and var?
A. let and const are function scoped
B. const can be reassigned
C. var is block scoped
D. let is block scoped, var is function scoped
Correct Answer: D
Explanation: let is block-scoped; var is function-scoped.
Bloom Level: Remember

55. One of the following selectors has the highest specificity?
A. menu .item
B. #header .menu
C. div span
D. ul>li
Correct Answer: B. #header .menu
Explanation: ID selector adds highest specificity.
Bloom Level: Apply

56. One of the following is an attribute of the <form> element which prevents a form from being validated when submitted?
A. novalidate
B. no-validate
C. validate="false"
D. skip-validation
Correct Answer: A. novalidate
Explanation: novalidate disables HTML5 form validation.
Bloom Level: Remember

57. Which of the following is not true about deadlocks?
A. Deadlocks can be provably avoided by defining a global resource acquisition order.
B. Deadlocks can ONLY occur if there is a circular wait for resources.
C. Strict priority schedulers use priority donation to prevent deadlocks.
D. A program in a safe state can eventually deadlock.
E. None of the above
Correct Answer: D
Explanation: A safe state cannot lead to deadlock.
Bloom Level: Understand

58. Among the following which one of the following describes correctly about a "race condition"?
A. A situation where multiple processes access shared resources concurrently in an unsafe manner
B. A situation where processes run on different CPUs
C. A situation where two processes share the same memory space
D. A situation where processes are in a deadlock
Correct Answer: A
Explanation: Race condition is unsafe concurrent access to shared data.
Bloom Level: Remember

59. Which one of the following statements is incorrect about device controller?
A. Works like an interface between a device and a device driver.
B. Performs error correction if necessary
C. An interface to convert serial bit stream to block of bytes
D. Software modules that can be plugged into an OS to handle a particular device
E. None of the above
Correct Answer: D
Explanation: Device controllers are hardware, not software modules.
Bloom Level: Understand

60. Logical memory is broken into blocks of the same size called ______.
A. Pages
B. Frames
C. Page table
D. Segmentation
E. none
Correct Answer: A. Pages
Explanation: Logical memory blocks are pages; physical memory blocks are frames.
Bloom Level: Remember

61. Which of the following scheduling algorithms is non-preemptive?
A. Round Robin
B. SJF
C. FCFS
D. Priority Scheduling (preemptive)
Correct Answer: C. FCFS
Explanation: First-Come, First-Served is non-preemptive.
Bloom Level: Remember

62. What is the main advantage of using the Round Robin (RR) scheduling algorithm?
A. It provides fair allocation of CPU time to all processes
B. It gives higher priority to CPU-bound processes
C. It minimizes the average waiting time for processes
D. It reduces the number of context switches
Correct Answer: A
Explanation: RR provides fair CPU time sharing.
Bloom Level: Understand

63. What does the term "swapping" refer to in the context of memory management?
A. Moving data from the cache to main memory
B. Moving entire processes between main memory and secondary storage
C. Shuffling virtual memory pages to reduce page faults
D. Dynamically resizing memory partitions based on demand
Correct Answer: B
Explanation: Swapping moves whole processes between memory and disk.
Bloom Level: Remember

64. What is the main goal of Software Engineering?
A. To create software as fast as possible
B. To write code without documentation
C. To develop software that is reliable, maintainable, and efficient
D. To avoid using any standard development process
Correct Answer: C
Explanation: Software engineering aims for quality, maintainability, and efficiency.
Bloom Level: Understand

65. Which of the following best describes a software process model?
A. A tool used for debugging code
B. A set of activities and associated results that produce a software product
C. A process that always executes in the same way in all software projects
D. A programming model used for web applications
Correct Answer: B
Explanation: Process models describe activities and artifacts.
Bloom Level: Remember

66. Which software development model is best suited for projects with well-understood requirements?
A. Waterfall model
B. Agile Model
C. Spiral Model
D. Incremental Model
Correct Answer: A. Waterfall model
Explanation: Waterfall works when requirements are stable.
Bloom Level: Understand

67. System Description: In a college portal system, instructors are expected to generate grade and then print the grade report so that they can sign on it and submit to the registrar.
Which of the following model best represents instructor?
A. Class
B. Object
C. Use case
D. Actor
Correct Answer: D. Actor
Explanation: Instructor interacts with the system, so is an actor.
Bloom Level: Understand

68. System Description: In a college portal system, instructors are expected to generate grade and then print the grade report so that they can sign on it and submit to the registrar.
Which of the following best models the grade report?
A. Entity class
B. Boundary class
C. Control Class
D. Entity object
Correct Answer: B. Boundary class
Explanation: Grade report is an output/report interface, typically a boundary class.
Bloom Level: Understand

69. System Description: In a college portal system, instructors are expected to generate grade and then print the grade report so that they can sign on it and submit to the registrar.
Which of the following is possible use case?
A. Grade report
B. Instructor
C. Portal
D. Generate grade
Correct Answer: D. Generate grade
Explanation: Use cases represent system functions; generating grade is a use case.
Bloom Level: Understand

70. A system design should be done based on ...
A. As-is scenario
B. Visionary scenario
C. Control class
D. As-is use case
Correct Answer: B. Visionary scenario
Explanation: Design targets the future/desired system.
Bloom Level: Understand

71. Which of the following is true about components?
A. They are deployable product to deliver the service of a subsystem
B. Cannot be reused from previous system
C. Should always be purchased from one of the commercially-off-the-shelf (COTS) components.
D. They are useful for fast development but does not facilitate modularity.
Correct Answer: A
Explanation: Components are deployable and provide subsystem services.
Bloom Level: Understand

72. When designing a system, what is the role of non-functional requirements (NFRs)?
A. They define services of the software
B. They specify programming languages to be used
C. They describe how the system performs under various conditions
D. They are not considered in the design phase
Correct Answer: C
Explanation: NFRs specify quality attributes and constraints.
Bloom Level: Understand

Design and Analysis of Algorithm
73. Which of the following violates the essential characteristics of a valid algorithm?
A. Produces a result after a finite number of steps
B. Accepts zero or more inputs
C. Allows for subjective interpretation of steps
D. Has clearly defined operations
Correct Answer: C
Explanation: Algorithms must be unambiguous.
Bloom Level: Understand

74. Why do we analyze algorithms?
A. To check syntax errors
B. To prove correctness and argue for efficiency
C. To reduce the lines of code necessary
D. To determine the behavior of an algorithm
Correct Answer: B
Explanation: Analysis evaluates correctness and resource usage.
Bloom Level: Understand

75. What is the RAM model used for in algorithm analysis?
A. Describing distributed computing
B. Estimating hardware costs
C. Modeling memory hierarchy and latency
D. Defining fundamental operations of a computer
Correct Answer: D
Explanation: RAM model defines basic operations for algorithm analysis.
Bloom Level: Remember

76. What is the major limitation of the Master Theorem?
A. It cannot be applied if subproblems are of significantly different sizes
B. It cannot handle recursion trees with a depth greater than log n
C. It assumes the input size is always a power of two
D. It gives only best-case complexity, not worst-case
Correct Answer: A
Explanation: Master Theorem requires equal-sized subproblems.
Bloom Level: Understand

77. Which edge type in DFS traversal indicates a cycle in a graph?
A. Forward edge
B. Tree edge
C. Back edge
D. Cross edge
Correct Answer: C. Back edge
Explanation: A back edge points to an ancestor, indicating a cycle.
Bloom Level: Remember

78. Which condition makes a problem suitable for dynamic programming?
A. It involves making the best choice at each step based solely on local information
B. It can be decomposed into subproblems that recur and share optimal substructure
C. It can be modeled using a recursion tree where only the leftmost path is considered
D. It can be divided into independent subproblems with a simple combination step
Correct Answer: B
Explanation: DP requires overlapping subproblems and optimal substructure.
Bloom Level: Understand

79. Which of the following best explains how greedy algorithms operate?
A. They prioritize minimum recursion depth over all other criteria
B. They explore all combinations before selecting an optimal solution
C. They choose the best local option in the hope of finding a global optimum
D. They break problems into overlapping subproblems and reuse solutions
Correct Answer: C
Explanation: Greedy makes locally optimal choices.
Bloom Level: Understand

Introduction to Artificial Intelligence
80. What is a rule-based system in the context of expert systems?
A. A system that applies a set of pre-defined rules to infer conclusions
B. A system where data is automatically processed
C. A system that generates rules from data automatically
D. A system with no predefined knowledge
Correct Answer: A
Explanation: Rule-based systems use predefined if-then rules.
Bloom Level: Remember

81. What is the time complexity of the Minimax algorithm without pruning, for a game tree of depth d and branching factor b?
A. O(b + d)
B. O(b^d)
C. O(d^b)
D. O(b*d)
Correct Answer: B. O(b^d)
Explanation: Minimax explores all nodes in the game tree.
Bloom Level: Remember

82. Which of the following is an example of a simple reflex agent?
A. A self-driving car planning a route
B. A chatbot giving intelligent replies
C. A thermostat turning on the heater when temperature is low
D. A robot learning from experience
Correct Answer: C
Explanation: Thermostat reacts directly to current temperature.
Bloom Level: Understand

83. Which search algorithm is guaranteed to find the optimal solution, if one exists, given uniform step costs?
A. Breadth-First Search
B. Depth-First Search
C. Hill Climbing
D. Random Search
Correct Answer: A. Breadth-First Search
Explanation: BFS is optimal for uniform step costs.
Bloom Level: Understand

84. In AI, a problem can be solved by searching when:
A. The solution is hardcoded
B. The path to the goal is unknown and must be discovered
C. The system has complete information
D. The solution is provided by the user
Correct Answer: B
Explanation: Search is used when the solution path is not directly known.
Bloom Level: Understand

85. In robotic exploration, which of the following search methods is typically preferred?
A. Depth-First Search
B. Blind Search
C. A* Search
D. Hill Climbing
Correct Answer: C. A* Search
Explanation: A* is efficient and uses heuristics.
Bloom Level: Understand

86. What does the following FOL sentence mean: ∃x (Dog(x) ∧ Barks(x))?
A. All dogs bark
B. No dogs bark
C. Some dogs don't bark
D. There is at least one dog that barks
Correct Answer: D
Explanation: Existential quantifier means at least one dog barks.
Bloom Level: Understand

Network and System Administration
87. What is the primary concern in data center management?
A. Designing websites for optimal performance
B. Managing power, cooling, and fire safety
C. Ensuring maximum social media engagement
D. Monitoring internal network traffic
Correct Answer: B
Explanation: Data centers focus on power, cooling, and safety.
Bloom Level: Remember

88. Which of the following is a key principle of system administration?
A. Installing multiple software on a server
B. Keeping systems outdated for stability
C. Automating repetitive tasks
D. Using manual backup methods
Correct Answer: C
Explanation: Automation improves efficiency and reliability.
Bloom Level: Understand

89. What is the first step in the bootstrapping process of an OS?
A. Loading the OS kernel into memory
B. Initializing multi-user operations
C. Configuring network interfaces
D. Executing system daemons
Correct Answer: A
Explanation: Bootstrap loads the kernel first.
Bloom Level: Remember

90. What is the primary function of a shell in UNIX/Linux?
A. Managing system hardware resources
B. Serving as a graphical interface for the OS.
C. Interpreting and executing user commands
D. Connecting remote servers via FTP
Correct Answer: C
Explanation: Shell interprets user commands.
Bloom Level: Remember

91. When does page fault occur?
A. The page is present in memory.
B. The deadlock occurs.
C. The page does not present in memory.
D. The buffering occurs.
Correct Answer: C
Explanation: Page fault occurs when the referenced page is not in memory.
Bloom Level: Remember

92. If the default gateway is configured incorrectly on a host, what is the impact on communications?
A. The host is unable to communicate with hosts on remote networks.
B. The host is unable to communicate on the local network.
C. The host is unable to communicate with hosts on both the local and remote networks.
D. The host cannot get an IP address from the DHCP server.
Correct Answer: A
Explanation: Default gateway is needed for remote networks.
Bloom Level: Understand

93. What is the primary purpose of log rotation in system administration?
A. To delete all logs automatically after a fixed time period
B. To increase system performance by disabling logging features
C. To prevent storage overflow and keep records organized
D. To randomly rename log files without archiving
Correct Answer: C
Explanation: Log rotation manages disk space and organization.
Bloom Level: Understand

Automata and Complexity Theory
94. When will an input be accepted by a Turing Machine?
A. If it reaches any state and has no possible move for an input symbol
B. If the machine consumes all the input symbols in one of the states
C. If the machine halts in a final state
D. If the machine enters into an infinite loop
Correct Answer: C
Explanation: TM accepts by halting in a final state.
Bloom Level: Remember

95. Which one of the following could be modeled using Turing Machine?
A. Non-Recursively Enumerable Languages
B. Non-Deterministic Finite Automata
C. Push Down Automata
D. Deterministic Finite Automata
Correct Answer: C
Explanation: Turing machines can simulate DFAs, NFAs, and PDAs.
Bloom Level: Understand

96. Which of the following is an incorrect statement?
A. All recursive languages are recursively enumerable
B. All recognizable languages are decidable
C. All recursively enumerable languages are recursive
D. Decidable problems can't be modeled by a Turing Machine
Correct Answer: B
Explanation: Recognizable does not imply decidable; RE is broader than recursive; decidable problems can be modeled by TM.
Bloom Level: Understand

97. Which one of the following statements is correct?
A. Nondeterministic FSA have memory
B. Turing Machine have an infinite memory
C. Deterministic FSA have memory
D. Push-down Automata have unrestricted memory
Correct Answer: B
Explanation: Turing machines have an infinite tape.
Bloom Level: Remember

98. When can we say two grammars are equivalent?
A. When the languages represented by both grammars are the same
B. When the language derived from one of the grammars become the subset of the other
C. When the alphabets of the two grammars are the same
D. When a single string is member of the language represented by both grammars
Correct Answer: A
Explanation: Equivalent grammars generate the same language.
Bloom Level: Understand

99. Which one of the following is a regular language?
A. Strings whose length is a sequence of prime numbers
B. Strings with substring ww^n in between
C. Palindrome strings
D. Strings with even number of Zero's
Correct Answer: D
Explanation: Even number of 0s is regular.
Bloom Level: Understand

100. What is the notation used to describe the sequence of states of a given automata for a given input?
A. Automaton
B. Instantaneous description
C. Computation
D. Transition function
Correct Answer: B. Instantaneous description
Explanation: ID describes the current state and remaining input.
Bloom Level: Remember

Computer Security
101. Which type of firewall is considered most secure but potentially slower?
A. Packet-filtering
B. Proxy firewall
C. Stateful inspection
D. NAT firewall
Correct Answer: B. Proxy firewall
Explanation: Proxy firewalls inspect at application layer, more secure but slower.
Bloom Level: Remember

102. Which access control model is based on the user's identity?
A. Mandatory Access Control (MAC)
B. Role-Based Access Control (RBAC)
C. Discretionary Access Control (DAC)
D. Rule-Based Access Control
Correct Answer: C. Discretionary Access Control (DAC)
Explanation: DAC grants access based on user identity/ownership.
Bloom Level: Remember

103. A brute-force attack in cryptography tries to:
A. Guess the encryption key by trying all possible combinations
B. Guess the encryption algorithm
C. Overload the CPU
D. Crack passwords by social engineering
Correct Answer: A
Explanation: Brute force tries all possible keys.
Bloom Level: Remember

104. Which of the following uses the same key for both encryption and decryption?
A. Public-key cryptography
B. Asymmetric encryption
C. Symmetric encryption
D. Hashing
Correct Answer: C. Symmetric encryption
Explanation: Symmetric encryption uses a shared secret key.
Bloom Level: Remember

105. Which of these can help mitigate the risk of Cross-Site Scripting (XSS)?
A. Disabling cookies
B. Sanitizing user input
C. Compressing data
D. Using weak encryption
Correct Answer: B
Explanation: Sanitizing/escaping user input prevents XSS.
Bloom Level: Understand

106. Which of the following is a common software vulnerability?
A. SQL injection
B. Firewall misconfiguration
C. IP spoofing
D. Packet sniffing
Correct Answer: A. SQL injection
Explanation: SQL injection is a common software vulnerability.
Bloom Level: Remember

107. Which is an example of multi-factor authentication in network security?
A. Password and CAPTCHA
B. Password and username
C. Password and fingerprint
D. Security question
Correct Answer: C. Password and fingerprint
Explanation: Combines something you know and something you are.
Bloom Level: Understand

Compiler Design
108. In a grammar with productions A→aB | bA | bBa, B→bB | cA | b; which terminal will belong to the first of B?
A. a
B. b
C. c
D. B and C
Correct Answer: D. B and C
Explanation: FIRST(B) includes b and c.
Bloom Level: Apply

109. Which action of the bottom-up parsing moves terminals from input buffer to the stack?
A. Shift
B. Accept
C. Reduce
D. augment
Correct Answer: A. Shift
Explanation: Shift moves input to stack.
Bloom Level: Remember

110. What is the name of a grammar in which all attributes of the grammar symbols are synthesized attributes and some form of inherited attributes?
A. S-attributed grammar
B. L-attributed grammar
C. M-attributed grammar
D. None
Correct Answer: B. L-attributed grammar
Explanation: L-attributed grammars allow limited inherited attributes.
Bloom Level: Remember

111. Which attribute's value is computed from the values of attributes at the children of that node in the parse tree?
A. Inherited attributes
B. Dependency attributes
C. Synthesized attributes
D. None
Correct Answer: C. Synthesized attributes
Explanation: Synthesized attributes are computed from children.
Bloom Level: Remember

112. Which one of the following is used to determine a series of characters as a token?
A. Lexeme
B. Alphabet
C. Grammar
D. None
Correct Answer: A. Lexeme
Explanation: Lexeme is the actual character sequence matched to a token.
Bloom Level: Remember

113. What is the other name given to the bottom-up parsing?
A. Shift-reduce parsing
B. Predictive parsing
C. Recursive descent parsing
D. Non-recursive parsing
Correct Answer: A. Shift-reduce parsing
Explanation: Bottom-up parsing is also called shift-reduce parsing.
Bloom Level: Remember

114. What we call a grammar that produces more than one parse tree for a particular string?
A. Regular
B. Ambiguous
C. Unambiguous
D. Non-regular
Correct Answer: B. Ambiguous
Explanation: Ambiguous grammar allows multiple parse trees.
Bloom Level: Remember

115. Which one of the following is not an approach for parsing?
A. Top-down approach
B. Bottom-up approach
C. Left-to-right approach
D. None
Correct Answer: C. Left-to-right approach
Explanation: Parsing approaches are top-down and bottom-up; left-to-right is a scanning direction.
Bloom Level: Understand
EOD;

// Let's parse questions by looking for numbers: 1. , 2. , ...
// Notice headings like "Database Systems", "Computer Organization and Architecture", etc.

$lines = explode("\n", str_replace("\r\n", "\n", $rawQuestions));

$questions = [];
$currentCategory = 'General / Programming';
$currentQ = null;
$state = 'seek'; // seek, question, options, answer, explanation, bloom

foreach ($lines as $line) {
    $trimmed = trim($line);
    if ($trimmed === '') {
        continue;
    }

    // Check course section headings
    if (in_array($trimmed, [
        'Database Systems',
        'Computer Organization and Architecture',
        'Data Structures and Algorithm',
        'Design and Analysis of Algorithm',
        'Introduction to Artificial Intelligence',
        'Network and System Administration',
        'Automata and Complexity Theory',
        'Computer Security',
        'Compiler Design'
    ])) {
        $currentCategory = $trimmed;
        continue;
    }

    // Check if new question starts e.g. "1. ", "2. ", ..., "115. "
    if (preg_match('/^(\d+)\.\s*(.*)$/', $trimmed, $m)) {
        if ($currentQ) {
            $questions[] = $currentQ;
        }
        $qNum = (int)$m[1];
        $currentQ = [
            'number' => $qNum,
            'course' => $currentCategory,
            'question_text' => $m[2],
            'options' => [],
            'correct_answer' => '',
            'correct_letter' => '',
            'explanation' => '',
            'bloom_level' => 'understand',
        ];
        $state = 'question_text';
        continue;
    }

    if (!$currentQ) continue;

    // Check Correct Answer line
    if (preg_match('/^Correct Answer:\s*(.*)$/i', $trimmed, $m)) {
        $ansText = $m[1];
        $currentQ['correct_answer'] = $ansText;
        if (preg_match('/^([A-E])\b/i', $ansText, $am)) {
            $currentQ['correct_letter'] = strtoupper($am[1]);
        }
        $state = 'after_answer';
        continue;
    }

    // Check Explanation line
    if (preg_match('/^Explanation:\s*(.*)$/i', $trimmed, $m)) {
        $currentQ['explanation'] = $m[1];
        $state = 'explanation';
        continue;
    }

    // Check Bloom Level line
    if (preg_match('/^Bloom Level:\s*(.*)$/i', $trimmed, $m)) {
        $currentQ['bloom_level'] = strtolower(trim($m[1]));
        $state = 'bloom';
        continue;
    }

    // Check Option line e.g. A. ..., B. ..., etc.
    if (preg_match('/^([A-E])[\.\)]\s*(.*)$/i', $trimmed, $m)) {
        $optLabel = strtoupper($m[1]);
        $optText = trim($m[2]);
        $currentQ['options'][$optLabel] = $optText;
        $state = 'options';
        continue;
    }

    // Otherwise append to current state
    if ($state === 'question_text') {
        if ($trimmed === 'text') {
            // code block marker
            continue;
        }
        $currentQ['question_text'] .= "\n" . $trimmed;
    } elseif ($state === 'explanation') {
        $currentQ['explanation'] .= " " . $trimmed;
    }
}

if ($currentQ) {
    $questions[] = $currentQ;
}

echo "Total parsed questions: " . count($questions) . "\n";

// Verify each question
$finalData = [];
foreach ($questions as $idx => $q) {
    $qText = trim($q['question_text']);
    $opts = [];
    $correctLetter = $q['correct_letter'];
    if (!$correctLetter && !empty($q['correct_answer'])) {
        // Find matching letter
        $firstChar = strtoupper(substr(trim($q['correct_answer']), 0, 1));
        if (in_array($firstChar, ['A', 'B', 'C', 'D', 'E'])) {
            $correctLetter = $firstChar;
        }
    }

    $answerString = '';
    foreach ($q['options'] as $label => $text) {
        $isCorrect = ($label === $correctLetter) ? 1 : 0;
        if ($isCorrect) {
            $answerString = $text;
        }
        $opts[] = [
            'option_label' => $label,
            'option_text' => $text,
            'is_correct' => $isCorrect
        ];
    }

    // If answerString is empty but correct_answer has text
    if (empty($answerString)) {
        $answerString = $q['correct_answer'];
    }

    $finalData[] = [
        'num' => $q['number'],
        'course' => $q['course'],
        'question_text' => $qText,
        'answer' => $answerString,
        'explanation' => $q['explanation'],
        'bloom_level' => $q['bloom_level'],
        'options' => $opts,
    ];
}

// Write the Seeder code
$out = "<?php\n\n";
$out .= "namespace Database\\Seeders\\Academic;\n\n";
$out .= "use Illuminate\\Database\\Seeder;\n";
$out .= "use Illuminate\\Support\\Facades\\DB;\n\n";
$out .= "class ComputerScienceModelExitExamSeeder extends Seeder\n";
$out .= "{\n";
$out .= "    public function run(): void\n";
$out .= "    {\n";
$out .= "        \$categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');\n";
$out .= "        if (!\$categoryId) {\n";
$out .= "            \$categoryId = DB::table('exam_categories')->where('name', 'Exit Exam')->value('id');\n";
$out .= "        }\n";
$out .= "        if (!\$categoryId) {\n";
$out .= "            \$categoryId = DB::table('exam_categories')->insertGetId([\n";
$out .= "                'name' => 'Exit Exam',\n";
$out .= "                'slug' => 'exit-exam',\n";
$out .= "                'description' => 'University exit examinations',\n";
$out .= "                'is_active' => 1,\n";
$out .= "                'created_at' => now(),\n";
$out .= "                'updated_at' => now(),\n";
$out .= "            ]);\n";
$out .= "        }\n\n";
$out .= "        \$csDeptId = DB::table('departments')->where('name', 'Computer Science')->whereNull('deleted_at')->value('id');\n";
$out .= "        if (!\$csDeptId) {\n";
$out .= "            \$csDeptId = DB::table('departments')->where('name', 'Computer Science')->value('id');\n";
$out .= "        }\n";
$out .= "        if (!\$csDeptId) {\n";
$out .= "            \$csDeptId = DB::table('departments')->insertGetId([\n";
$out .= "                'name' => 'Computer Science',\n";
$out .= "                'abbreviation' => 'CS',\n";
$out .= "                'college_id' => 1,\n";
$out .= "                'exam_category_id' => \$categoryId,\n";
$out .= "                'created_at' => now(),\n";
$out .= "                'updated_at' => now(),\n";
$out .= "            ]);\n";
$out .= "        }\n\n";
$out .= "        \$userId = DB::table('users')->value('id') ?? 1;\n\n";
$out .= "        // Find or create exam\n";
$out .= "        \$examTitle = 'Computer Science Model Exit Examination';\n";
$out .= "        \$existingExam = DB::table('exams')->where('exam_title', \$examTitle)->first();\n";
$out .= "        if (\$existingExam) {\n";
$out .= "            \$examId = \$existingExam->id;\n";
$out .= "            DB::table('exams')->where('id', \$examId)->update([\n";
$out .= "                'category_id' => \$categoryId,\n";
$out .= "                'department_id' => \$csDeptId,\n";
$out .= "                'description' => 'Computer Science Model Exit Examination covering C++ Programming, Database Systems, Object-Oriented Programming (Java), Computer Organization and Architecture, Computer Networks, Data Structures and Algorithms, Web Programming, Operating Systems, Software Engineering, Design and Analysis of Algorithms, Artificial Intelligence, Network and System Administration, Automata and Complexity Theory, Computer Security, and Compiler Design.',\n";
$out .= "                'total_time' => 180,\n";
$out .= "                'is_active' => 1,\n";
$out .= "                'updated_at' => now(),\n";
$out .= "            ]);\n";
$out .= "        } else {\n";
$out .= "            \$examId = DB::table('exams')->insertGetId([\n";
$out .= "                'exam_title' => \$examTitle,\n";
$out .= "                'category_id' => \$categoryId,\n";
$out .= "                'department_id' => \$csDeptId,\n";
$out .= "                'description' => 'Computer Science Model Exit Examination covering C++ Programming, Database Systems, Object-Oriented Programming (Java), Computer Organization and Architecture, Computer Networks, Data Structures and Algorithms, Web Programming, Operating Systems, Software Engineering, Design and Analysis of Algorithms, Artificial Intelligence, Network and System Administration, Automata and Complexity Theory, Computer Security, and Compiler Design.',\n";
$out .= "                'total_time' => 180,\n";
$out .= "                'is_active' => 1,\n";
$out .= "                'created_by' => \$userId,\n";
$out .= "                'created_at' => now(),\n";
$out .= "                'updated_at' => now(),\n";
$out .= "            ]);\n";
$out .= "        }\n\n";
$out .= "        // Clear existing questions for idempotency\n";
$out .= "        \$existingQIds = DB::table('exam_questions')->where('exam_id', \$examId)->pluck('question_id');\n";
$out .= "        if (\$existingQIds->isNotEmpty()) {\n";
$out .= "            DB::table('exam_questions')->where('exam_id', \$examId)->delete();\n";
$out .= "            DB::table('question_options')->whereIn('question_id', \$existingQIds)->delete();\n";
$out .= "            DB::table('questions')->whereIn('id', \$existingQIds)->delete();\n";
$out .= "        }\n\n";
$out .= "        \$questions = [\n";

foreach ($finalData as $item) {
    $out .= "            [\n";
    $out .= "                'question_text' => " . var_export($item['question_text'], true) . ",\n";
    $out .= "                'answer' => " . var_export($item['answer'], true) . ",\n";
    $out .= "                'explanation' => " . var_export($item['explanation'], true) . ",\n";
    $out .= "                'bloom_level' => " . var_export($item['bloom_level'], true) . ",\n";
    $out .= "                'options' => [\n";
    foreach ($item['options'] as $o) {
        $out .= "                    ['option_label' => " . var_export($o['option_label'], true) . ", 'option_text' => " . var_export($o['option_text'], true) . ", 'is_correct' => " . $o['is_correct'] . "],\n";
    }
    $out .= "                ],\n";
    $out .= "            ],\n";
}

$out .= "        ];\n\n";
$out .= "        \$order = 1;\n";
$out .= "        foreach (\$questions as \$q) {\n";
$out .= "            \$qId = DB::table('questions')->insertGetId([\n";
$out .= "                'question_text' => \$q['question_text'],\n";
$out .= "                'question_type' => 'multiple_choice',\n";
$out .= "                'answer' => \$q['answer'],\n";
$out .= "                'explanation' => \$q['explanation'],\n";
$out .= "                'bloom_level' => \$q['bloom_level'] ?? 'remember',\n";
$out .= "                'points' => 1,\n";
$out .= "                'created_by' => \$userId,\n";
$out .= "                'created_at' => now(),\n";
$out .= "                'updated_at' => now(),\n";
$out .= "            ]);\n\n";
$out .= "            DB::table('exam_questions')->insert([\n";
$out .= "                'exam_id' => \$examId,\n";
$out .= "                'question_id' => \$qId,\n";
$out .= "                'order_number' => \$order++,\n";
$out .= "                'points' => 1,\n";
$out .= "                'created_at' => now(),\n";
$out .= "                'updated_at' => now(),\n";
$out .= "            ]);\n\n";
$out .= "            foreach (\$q['options'] as \$opt) {\n";
$out .= "                DB::table('question_options')->insert([\n";
$out .= "                    'question_id' => \$qId,\n";
$out .= "                    'option_label' => \$opt['option_label'],\n";
$out .= "                    'option_text' => \$opt['option_text'],\n";
$out .= "                    'is_correct' => \$opt['is_correct'],\n";
$out .= "                ]);\n";
$out .= "            }\n";
$out .= "        }\n\n";
$out .= "        if (isset(\$this->command)) {\n";
$out .= "            \$this->command->info('Computer Science Model Exit Examination seeded successfully with ' . count(\$questions) . ' questions.');\n";
$out .= "        }\n";
$out .= "    }\n";
$out .= "}\n";

$targetPath = __DIR__ . '/../database/seeders/Academic/ComputerScienceModelExitExamSeeder.php';
file_put_contents($targetPath, $out);
echo "Written to: " . $targetPath . " (" . strlen($out) . " bytes)\n";
