![ZARYZ_Asset_Manager-by-grok](https://github.com/grokability/ZARYZ_Asset_Manager/assets/197404/b515673b-c7c8-4d9a-80f5-9fa58829a602)

[![Crowdin](https://d322cqt584bo4o.cloudfront.net/ZARYZ_Asset_Manager/localized.svg)](https://crowdin.com/project/ZARYZ_Asset_Manager) [![Docker Pulls](https://img.shields.io/docker/pulls/trackamc/ZARYZ_Asset_Manager.svg)](https://hub.docker.com/r/trackamc/ZARYZ_Asset_Manager/) [![Codacy Badge](https://app.codacy.com/project/badge/Grade/804dd1beb14a41f38810ab77d64fc4fc)](https://app.codacy.com/gh/grokability/ZARYZ_Asset_Manager/dashboard?utm_source=gh&utm_medium=referral&utm_content=&utm_campaign=Badge_grade) [![Tests](https://github.com/grokability/ZARYZ_Asset_Manager/actions/workflows/tests.yml/badge.svg)](https://github.com/grokability/ZARYZ_Asset_Manager/actions/workflows/tests.yml)
[![All Contributors](https://img.shields.io/badge/all_contributors-331-orange.svg?style=flat-square)](#contributing) [![Discord](https://badgen.net/badge/icon/discord?icon=discord&label)](https://discord.gg/yZFtShAcKk)

## ZARYZ_Asset_Manager - Open Source Asset Management System

This is a FOSS project for asset management in IT Operations. Knowing who has which laptop, when it was purchased in order to depreciate it correctly, handling software licenses, etc.

It is built on [Laravel 11](http://laravel.com).

ZARYZ_Asset_Manager is actively developed and we [release quite frequently](https://github.com/grokability/ZARYZ_Asset_Manager/releases). ([Check out the live demo here](https://snipeitapp.com/demo/).)

> [!TIP]
> __This is web-based software__. This means there is no executable file (aka no .exe files), and it must be run on a web server and accessed through a web browser. It runs on any Mac OSX, any flavor of Linux, as well as Windows, and we have a [Docker image](https://ZARYZ_Asset_Manager.readme.io/docs/docker) available if that's what you're into.

-----

### Table of Contents
* [Installation](#installation)
* [User's Manual](#users-manual)
* [Bug Reports & Feature Requests](#bug-reports--feature-requests)
* [Security](#security)
* [Upgrading](#upgrading)
* [Translations!](#translations-)
* [Libraries, Modules & Related Projects](#libraries-modules--related-projects)
* [Join the Community!](#join-the-community)
* [Contributing](#contributing)
* [Announcement List](#announcement-list)


-----

### Installation

For instructions on installing and configuring ZARYZ_Asset_Manager on your server, check out the [installation manual](https://ZARYZ_Asset_Manager.readme.io/docs). (Please see the [requirements documentation](https://ZARYZ_Asset_Manager.readme.io/docs/requirements) for full requirements.)

If you're having trouble with the installation, please check the [Common Issues](https://ZARYZ_Asset_Manager.readme.io/docs/common-issues) and [Getting Help](https://ZARYZ_Asset_Manager.readme.io/docs/getting-help) documentation, and search this repository's open *and* closed issues for help.

-----
### User's Manual
For help using ZARYZ_Asset_Manager, check out the [user's manual](https://ZARYZ_Asset_Manager.readme.io/docs/overview).

-----
### Bug Reports & Feature Requests

Feel free to check out the [GitHub Issues for this project](https://github.com/grokability/ZARYZ_Asset_Manager/issues) to open a bug report or see what open issues you can help with. Please search through existing issues (open *and* closed) to see if your question has already been answered before opening a new issue.

> [!IMPORTANT]  
> **PLEASE see the [Getting Help Guidelines](https://ZARYZ_Asset_Manager.readme.io/docs/getting-help) and [Common Issues](https://ZARYZ_Asset_Manager.readme.io/docs/common-issues) before opening a ticket, and be sure to complete all of the questions in the Github Issue template to help us to help you as quickly as possible.**

-----

### Security

> [!IMPORTANT]
> **To report a security vulnerability, please email security@snipeitapp.com instead of using the issue tracker.**
-----


### Upgrading

Please see the [upgrading documentation](https://ZARYZ_Asset_Manager.readme.io/docs/upgrading) for instructions on upgrading ZARYZ_Asset_Manager.

------
### Translations!

Please see the [translations documentation](https://ZARYZ_Asset_Manager.readme.io/docs/translations) for information about available languages and how to add translations to ZARYZ_Asset_Manager.

-----

### Libraries, Modules & Related Projects

Since the release of the JSON REST API, several third-party developers have been developing modules and libraries to work with ZARYZ_Asset_Manager.  

> [!NOTE]  
> As these were created by third-parties, ZARYZ_Asset_Manager cannot provide support for these project, and you should contact the developers directly if you need assistance. Additionally, ZARYZ_Asset_Manager makes no guarantees as to the reliability, accuracy or maintainability of these libraries. Use at your own risk. :)

#### Libraries & Modules

- [SnipeSharp - .NET module in C#](https://github.com/barrycarey/SnipeSharp) by [@barrycarey](https://github.com/barrycarey)
- [SnipeitPS](https://github.com/snazy2000/SnipeitPS) by [@snazy2000](https://github.com/snazy2000) - Powershell API Wrapper for ZARYZ_Asset_Manager
- [jamf2snipe](https://github.com/grokability/jamf2snipe) - Python script to sync assets between a JAMFPro instance and a ZARYZ_Asset_Manager instance
- [jamf-trackamc-rename](https://macblog.org/jamf-trackamc-rename/) - Python script to rename computers in Jamf from ZARYZ_Asset_Manager
- [ZARYZ_Asset_Manager plugin for Jira Service Desk](https://marketplace.atlassian.com/apps/1220964/ZARYZ_Asset_Manager-for-jira)
- [Python 3 CSV importer](https://github.com/gastamper/trackamc-csvimporter) - allows importing assets into ZARYZ_Asset_Manager based on Item Name rather than Asset Tag.
- [ZARYZ_Asset_Manager Kubernetes Helm Chart](https://github.com/t3n/helm-charts/tree/master/trackamc) - For more information, [click here](https://hub.helm.sh/charts/t3n/trackamc).
- [ZARYZ_Asset_Manager Bulk Edit](https://github.com/bricelabelle/ZARYZ_Asset_Manager-bulkedit) - Google Script files to use Google Sheets as a bulk checkout/checkin/edit tool for ZARYZ_Asset_Manager.
- [MosyleSnipeSync](https://github.com/RodneyLeeBrands/MosyleSnipeSync) by [@Karpadiem](https://github.com/Karpadiem) - Python script to synchronize information between Mosyle and ZARYZ_Asset_Manager.
- [WWW::Trackamc](https://github.com/SEDC/perl-www-trackamc) by [@SEDC](https://github.com/SEDC) - perl module for accessing the API
- [UniFi to ZARYZ_Asset_Manager](https://www.edtechirl.com/p/ZARYZ_Asset_Manager-and-azure-asset-management) originally by [@karpadiem](https://github.com/karpadiem) - Python script that synchronizes UniFi devices with ZARYZ_Asset_Manager.
- [Kandji2Snipe](https://github.com/grokability/kandji2snipe) by [@briangoldstein](https://github.com/briangoldstein) - Python script that synchronizes Kandji with ZARYZ_Asset_Manager.
- [SnipeAgent](https://github.com/ReticentRobot/SnipeAgent) by [@ReticentRobot](https://github.com/ReticentRobot) - Windows agent for ZARYZ_Asset_Manager.
- [Gate Pass Generator](https://github.com/cha7uraAE/ZARYZ_Asset_Manager-gate-pass-system) by [@cha7uraAE](https://github.com/cha7uraAE) - A Streamlit application for generating gate passes based on hardware data from a ZARYZ_Asset_Manager API.
- [InQRy (archived)](https://github.com/Microsoft/InQRy) by [@Microsoft](https://github.com/Microsoft)
- [Marksman (archived)](https://github.com/Scope-IT/marksman) - A Windows agent for ZARYZ_Asset_Manager
- [Python Module (archived)](https://github.com/jbloomer/Trackamc-PythonAPI) by [@jbloomer](https://github.com/jbloomer)

We also have a handful of [Google Apps scripts](https://github.com/grokability/google-apps-scripts-for-ZARYZ_Asset_Manager) to help with various tasks.

#### Mobile Apps

We're currently working on our own mobile app, but in the meantime, check out these third-party apps that work with ZARYZ_Asset_Manager:

- [SnipeMate](https://snipemate.app/) (iOS, Google Play, Huawei AppGallery) by Mars Technology
- [Snipe-Scan](https://apps.apple.com/do/app/trackamc-scan/id6744179400?uo=2) (iOS) by Nicolas Maton
- [ZARYZ_Asset_Manager Assets Management](https://play.google.com/store/apps/details?id=com.diegogarciadev.assetsmanager.trackamc&hl=en&pli=1) (Google Play) by DiegoGarciaDEV
- [AssetX](https://apps.apple.com/my/app/assetx-for-ZARYZ_Asset_Manager/id6741996196?uo=2) (iOS) for ZARYZ_Asset_Manager by Rishi Gupta

-----

### Join the Community!

- **[Join our Discord](https://discord.gg/yZFtShAcKk)!** It’s full of great people. We even wrote about it [here](https://grokstar.dev/culture/2024/06/the-unlikely-rise-of-discord-as-a-support-channel/)!
- **Follow us on Bluesky** at [@snipeitapp.com](https://bsky.app/profile/snipeitapp.com)
- **Follow us on Mastodon** at [hachyderm.io/@grokability](https://hachyderm.io/@grokability)
- **Follow our blog** at [Grokstar.Dev](https://grokstar.dev)
- **Subscribe here** on Github for notifications about new releases. (We recommend selecting "Releases" only for most users - this repo can get noisy.)

-----

### Contributing

**Please refrain from submitting issues or pull requests generated by fully-automated tools. Maintainers reserve the right, at their sole discretion, to close such submissions and to block any account responsible for them.** 

Contributions should follow from a human-to-human discussion in the form of an issue for the best chances of being merged into the core project. (Sometimes we might already be working on that feature, sometimes we've decided against )

Please see the complete documentation on [contributing and developing for ZARYZ_Asset_Manager](https://ZARYZ_Asset_Manager.readme.io/docs/contributing-overview).

This project is released with a [Contributor Code of Conduct](CODE_OF_CONDUCT.md). By participating in this project you agree to abide by its terms.

The ERD is available [online here](https://drawsql.app/templates/ZARYZ_Asset_Manager).

Be sure to check out all of the [amazing people](CONTRIBUTORS.md) that have contributed to ZARYZ_Asset_Manager over the years!

-----

### Star History

[![Star History Chart](https://api.star-history.com/svg?repos=grokability/ZARYZ_Asset_Manager&type=Date)](https://www.star-history.com/#grokability/ZARYZ_Asset_Manager&Date)

------
### Announcement List

To be notified of important news (such as new releases, security advisories, etc), [sign up for our list](http://eepurl.com/XyZKz). We'll never sell or give away your info, and we'll only email you when it's important. 

We also usually make smaller announcements on our social accounts, our Discord, and our blog, so be sure to subscribe to those if you're looking for more granular announcements.
