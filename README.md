# 🛡️ 5uhag Honeypot Sentinel

![Security Status](https://img.shields.io/badge/Security-Active-green?style=for-the-badge&logo=kalilinux)
![PHP](https://img.shields.io/badge/Backend-PHP-blue?style=for-the-badge&logo=php)
![Database](https://img.shields.io/badge/Database-MySQL-orange?style=for-the-badge&logo=mysql)

### ⚠️ Disclaimer
> **Educational Purpose Only.** This tool is designed for **defensive security research** and **threat intelligence gathering**. It acts as a passive trap for analyzing attack patterns.

---

## 🔍 Overview
**5uhag-honeypot** is a lightweight Web Trap designed to mimic a vulnerable Administration Portal. It silently captures malicious traffic, analyzing:
* **SQL Injection Attempts** (e.g., `' OR 1=1`)
* **Brute Force Payloads**
* **Scanner Signatures** (User-Agents like Hydra, Burp Suite, Nmap)

## ⚡ Features
* **Deception UI:** Realistic "Admin Login" interface to bait attackers.
* **Stealth Logging:** Captures IP Address, Timestamp, and Headers without alerting the intruder.
* **Threat Analysis:** categorization of attacks (Critical/Low).
* **Anti-Fingerprinting:** Delays responses to confuse automated brute-force tools.

## 🛠️ Installation (Local Testing)
1.  Clone the repository:
    ```bash
    git clone [https://github.com/5uhag/5uhag-honeypot-threat-intel.git](https://github.com/5uhag/5uhag-honeypot-threat-intel.git)
    ```
2.  Move files to your XAMPP `htdocs` folder.
3.  Import `database.sql` into phpMyAdmin.
4.  Configure `db_connect.php` with your local credentials.
5.  Start Apache & MySQL.

## 📊 Threat Intelligence Schema
The system captures data in the following structure:
| Column | Description |
| :--- | :--- |
| `attacker_ip` | Source IP of the request |
| `payload` | The username/password attempted |
| `signature` | Detected attack type (SQLi, XSS) |

---
*Maintained by [5uhag](https://github.com/5uhag)*
