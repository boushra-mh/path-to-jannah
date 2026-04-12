# 🕌 Path to Jannah - Islamic Backend API

A Laravel-based backend API that provides essential Islamic services such as Quran, Prayer Times, and Qibla direction.  
Built using clean architecture principles with Service Layer pattern and external APIs integration.

---

## 🚀 Overview

This project is a real-world backend system designed to support Islamic applications (mobile or web).  
It focuses on clean code, scalability, and separation of concerns.

---

## ✨ Features

### 📖 Quran Module
- Get all Surahs
- Get Surah details by ID
- Get Surah with audio recitation

### 🕌 Prayer Times Module
- Get daily prayer times
- Location-based calculation (city or coordinates)

### 🧭 Qibla Direction Module
- Calculate Qibla direction using latitude & longitude
- Real-time direction response

---

## 🧱 Architecture

- Controllers → Handle requests only
- Services → Business logic layer
- External APIs → AlQuran Cloud & AlAdhan API
- RESTful API design
- Clean separation of concerns

---

## 🛠️ Tech Stack

- Laravel 10+
- PHP
- Laravel HTTP Client
- RESTful APIs
- Service Layer Architecture

---

## 📡 API Endpoints

### 📖 Quran
- GET /api/surahs  
- GET /api/surah/{id}  
- GET /api/surah-audio/{id}  

### 🕌 Prayer Times
- GET /api/prayer-times  

### 🧭 Qibla Direction
- GET /api/qibla?lat={latitude}&lng={longitude}

---

## ⚙️ Installation

```bash
git clone https://github.com/boushra-mh/path-to-jannah.git

cd path-to-jannah

composer install

cp .env.example .env

php artisan key:generate

php artisan serve