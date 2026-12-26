---
title: Connect Uklon
description: How to connect Uklon to the Garage24 dashboard: where to get the keys, where to enter them, how to link drivers and vehicles so trips and earnings are calculated by themselves.
---

# Connect Uklon

Once connected, Uklon trips arrive in the dashboard by themselves: "Driver earnings", economics and reports all
rely on them. It is usually connected once, by the owner or an administrator.

## 1. Get the keys

Ask your Uklon manager for Partner API access for the fleet. They will give you three values: **Fleet ID**,
**Client ID** and **Client Secret**.

## 2. Enter them in the dashboard

Open "Uklon integration", then "Settings", the "API access" tab.

![](screen:help-uklon-settings)

1. "Integration name": anything, so you recognise the connection.
2. "Fleet ID", "Client ID" and "Client Secret": what your Uklon manager gave you.
3. Turn on "Active" and click "Save".

## 3. Link drivers and vehicles

For an Uklon trip to be recorded against the right driver and vehicle, they have to be linked:

1. "Drivers", then "Driver list", the "Link with Uklon" button.
2. "Vehicles", the "Link with Uklon" button.

Newcomers do not have to be added by hand. On the "Background updates" tab, turn on "New drivers" and "New
vehicles": whoever appears in the Uklon fleet is added by themselves, with the status "New" and the "Incomplete
profile" mark. If you already have such a driver or vehicle (the same phone or plate number), they are only linked.

## 4. Check

After a few minutes, trips appear in "Uklon integration", then "Orders", and in "Driver earnings" with the "Uklon
data: online" label. Past weeks can be loaded there too, on the "Background updates" tab.

## What comes from Uklon and how often

1. **Trips** are checked by the dashboard every minute, so new ones appear within a few minutes of finishing.
   Together with the amount come cash, tips and Uklon compensation: from these, the
   [earnings report](/en/help/earnings) works out how much the driver has already taken in hand and how much they
   are owed.
2. **New drivers and vehicles from the fleet** are pulled in once a day, at night. So a driver added to Uklon today
   appears in the dashboard the next morning (if "New drivers" is turned on). If you do not want to wait, link them
   manually.
3. **Branding bonuses** are also updated once a day, at night.

## The first week after connecting

1. **Day 1.** Keys, "Active", check "Orders". Link the drivers and vehicles that are already in the dashboard.
2. **Days 2 and 3.** Look at "Driver earnings": is everyone who drove in the report? Anyone missing is not linked.
3. **End of the week.** Compare the weekly total with the Uklon fleet account. If it matches, from then on you can
   trust the report and calculate payouts in Garage24 alone.

## Keeping the keys safe

The Client Secret gives access to your fleet's data. Enter it only in the dashboard and do not forward it in chats.
If the key may have reached outsiders, ask your Uklon manager for a new one and replace it on the "API access" tab.

## If something is wrong

1. No trips: check the keys and that the connection is "Active".
2. There is a trip, but the driver is not in "Driver earnings": the driver is not linked with Uklon. Link them in the
   "Driver list".

## For the fleet owner

Uklon integration saves a taxi fleet the most time: there is no need to export trips every week and put them
together in spreadsheets. Garage24 connects to the Uklon Partner API; trips, cash and tips arrive by themselves,
and driver earnings and the economics of each vehicle are calculated automatically. New drivers and vehicles from
the Uklon fleet are added to the dashboard without manual entry.

**Where do I get the keys?** From your Uklon manager: Fleet ID, Client ID and Client Secret.

**How quickly do trips arrive?** Within a few minutes of finishing.

**How much does it cost?** The start is free, after that you pay for actual use: a subscription fee and only active
vehicles. The details are on the [pricing](https://g24.com.ua/en/pricing) page.

[Try Garage24 in your fleet](https://g24.com.ua/en/pricing)
