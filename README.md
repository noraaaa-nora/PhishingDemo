# Phishing Attack Simulation on Facebook Login Page

## Project Overview
This repository contains a controlled lab simulation built for the **Siri Course VAPT (Vulnerability Assessment and Penetration Testing)** curriculum. The project demonstrates how social engineering tactics coordinate with cloned Graphic User Interfaces (GUIs) to intercept user credentials in plain text before seamlessly redirecting the target to minimize suspicion. 

The primary objective of this project is educational: analyzing the technical flaws in form authentication and understanding enterprise-grade defensive protocols.

---

## ⚠️ TECHNICAL SAFETY & EDUCATIONAL DISCLAIMER
**This project is for educational, research, and authorized VAPT testing purposes only.** 
* All credential harvesting and processing are executed strictly inside an isolated local staging sandbox (`localhost`).
* No live production environments were targeted, and no real-world user credentials were collected or stored.
* The mock forms and processing engines are configured to accept only dummy demonstration data to illustrate tactical concepts safely to a classroom audience.

---

## 🛠️ System Architecture & Mechanics

### 1. Frontend Node (`index.html`)
* A static replica of the target authentication interface designed to study visual social engineering triggers.
* Form action parameters are edited to route inputs locally rather than hitting live production APIs.

### 2. Processing Engine (`post.php`)
* Intercepts incoming global POST data tracking strings.
* Commits plaintext inputs cleanly to an administrative local log file.
* Executes immediate server-side loopback redirection to the live domain, masking the intercept layer.

### 3. Secure Admin Panel (`admin.php`)
* A protected backend interface requiring administrator authentication (`admin` / `pass1234`).
* Dynamically extracts and presents the data log stream visually right inside the web viewport for live grading.

---

## 🚀 Deployment and Demonstration Setup

### Prerequisites
* PHP Development Server Environment (PHP 8.x)
* Microsoft Dev Tunnels / Port Forwarding infrastructure (for network sharing)

### Local Launch Setup
1. Clone this repository to your local VAPT testing workspace.
2. Initiate the PHP local network server:
   ```bash
   php -S localhost:8080
   ```
3. Expose the local endpoint via VS Code Port Forwarding to share the staging URL with authorized demonstration clients.
4. Access the administrative logging console at `http://localhost:8080/admin.php`.

---

## 🛡️ Strategic Defensive Remediation
To mitigate the risks associated with the credential harvesting vectors demonstrated in this lab, organizations must deploy the following layered security controls:
1. **Cryptographic Gateway Records:** Strict deployment of SPF, DKIM, and DMARC parameters to auto-drop spoofed email structures.
2. **Multi-Factor Authentication (MFA):** Implementation of out-of-band hardware tokens to render static captured credentials useless.
3. **Domain Verification Verification:** Training users to verify Top-Level Domain (TLD) roots and active SSL certificates prior to authentication.

A controlled VAPT simulation of credential harvesting on a cloned login interface for the Siri Course. Interactive case study available at: https://phishresearch-fsjfhsyg.manus.space/
