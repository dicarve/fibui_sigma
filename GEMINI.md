## System Description
* This project is a web application that allows faculty student organization to apply and submit their event/activities in the faculty campus.
* Student organization will fill required event data such as:
    - Name of Event
    - Location of Event
    - Date of Event (From and Until)
    - Time of Event
    - Name of Student Organization
    - Name of Event's Project Officer
    - Event's Proposal Document
* All users must be registered and autheticated to submit their event proposal.
* The events will and must approved by the faculty student affair manager.
* The events also contains application to borrow faculty's facilities such as classroom and auditorium.
* The events application to borrow faculty's facilities will and must be approved by the faculty general affair manager
* Two type of roles: Administrator/Admin, Student/Organization, and Faculty Manager
* Student/Organization can apply for events and facilities and can all the events that they applied.
* Faculty Manager can see all registered events, approve or reject the events but cannot edit or delete the events.
* Administrator/Admin can do everything, including managing the events in the admin dashboard.

## System Architecture
* This project uses Trongate PHP Framework. Please refer to the Trongate documentation for more information.
* The project is built using PHP 8+.
* The project uses MariaDB or MySQL.

## Coding Style
* Use verbose and descriptive variable names.
* Write comments to explain the code.
* Every class must have a docblock.
* Every function must have a docblock.

## Interface
* The primary color of the app is orange on top of white background.
* The project uses Tailwind CSS.
* The project uses Bootstrap 5 Icons.
* Clean and modern interface.
* Responsive design.
* Easy to use.
* Prefer performance than fancy features.
* No inline styles. Use Tailwind CSS classes instead.
* Custom CSS files to override Tailwind CSS classes are allowed. But keep it minimal.
* Use tailwindcss binary from: /opt/homebrew/bin/tailwindcss
