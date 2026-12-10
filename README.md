# TravelHub

TravelHub is a travel booking web application developed with **PHP**, **MySQL** and **Bootstrap**.

It helps **travelers find and book hotels, flights, tours and rental cars**, and gives **administrators and guides** their own space to manage the platform and its services.

## Features

- Browse hotels and rooms, flights, tours and rental cars
- Online reservations
- Dashboards and management pages
- **AI travel assistant**: type a request in French (for example `hôtel à Dubaï pour 2 personnes`) and get matching offers with an explanation. It is a rule-based system that works without any external API.

## Installation

1. Install [XAMPP](https://www.apachefriends.org/).
2. Copy the project into `C:\xampp\htdocs\TravelHub`.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. In [phpMyAdmin](http://localhost/phpmyadmin), create a database named `travelhub` and import `travelhub.sql`.
5. Open <http://localhost/TravelHub/>.

The AI assistant is available at <http://localhost/TravelHub/assistant_ia.php>.
