---
title: Vehicles
description: How to run a fleet in the Garage24 dashboard: add a vehicle, assign a driver, update mileage, a QR sticker for the cabin, downtime and repairs.
---

# Vehicles

All of the fleet's vehicles are in "Vehicles", then "Vehicles". Here you see who is on which vehicle, its mileage
and when it was last updated, and which vehicles are at the service station right now.

![](screen:help-vehicles)

Each row shows: plate number and model, fuel, status, the driver with their phone number, mileage. The date under
the mileage shows when it was updated: green if up to 3 days ago, orange if up to a week, red if more than a week.
Red means the maintenance count may be lagging behind. Vehicles that have left the fleet are separate, on the
"Disposed" tab.

## Add a vehicle

Click "Add vehicle", enter the plate number, make, model, fuel and mileage, and save. So that Uklon trips are
counted for this vehicle, link it to the vehicle in Uklon with the "Link with Uklon" button. Many vehicles at once
can be uploaded from Excel with the "Import" button.

## What you can do with a vehicle

Click "⋮" at the end of the row:

![](screen:help-vehicles-menu)

1. "Update mileage": if the driver has not entered it, type in the odometer reading.
2. "Maintenance": record a service visit, see [Vehicle maintenance](/en/help/maintenance) for details.
3. "Mark as unavailable": the vehicle is at the service station, after an accident or at the impound lot. It will
   not be put on a shift, and when it is back, use "Return to service".
4. "QR code": print the sticker and put it up in the cabin. A driver or an inspector who scans it sees the
   vehicle's documents, the assigned driver and the dispatcher's contact.
5. "Assign driver" or "Return vehicle", if the driver did not do it in the app.
6. "Transfer to another fleet" and "Remove from fleet", when the vehicle has been sold or moved.

## Pages in the "Vehicles" menu

Besides the list, the "Vehicles" menu has a few more pages. Each one answers one question:

1. **"Vehicle condition"**: photos and videos of the vehicle's condition that drivers take in the app, for example
   when they take a vehicle. Click a report to view the gallery. Useful when you need to find out who scratched the
   bumper.
2. **"Unavailability"**: when and why a vehicle was not working (service station, accident, impound lot). From here
   you see how many days the vehicle stood idle in a month.
3. **"Mileage"**: every odometer reading entered and where it came from: the app, the Telegram bot, the dashboard
   or a driver assignment. A wrong entry can be corrected or deleted.
4. **"Documents"**: insurance, registration certificate and other vehicle documents with an expiry date. Those
   that expire in less than 30 days are marked "Expiring soon", expired ones are marked inactive. They are sorted by
   expiry date by default, so the most urgent are at the top.

## Why mileage matters so much

[Maintenance](/en/help/maintenance) deadlines depend on mileage: if it is not updated, the dashboard assumes the
vehicle is standing still and will not remind you about the service. The simplest way is for the driver to enter
the mileage themselves, in the app or the bot, for example once a week or when returning the vehicle. The colour of
the date under the mileage in the list tells you whom to remind.

## Typical situations

1. **A vehicle was in an accident.** "⋮", then "Mark as unavailable", the reason and the date. The vehicle
   disappears from the choice in the schedule, and the downtime goes into "Unavailability". Damage can be charged to
   the driver as a debt on the [Drivers](/en/help/drivers) page.
2. **A new driver takes a vehicle.** Have them accept it in the app and take condition photos. That way "Vehicle
   condition" keeps proof of what the vehicle was like at handover.
3. **A vehicle was sold.** "Remove from fleet". It moves to the "Disposed" tab, and its whole history stays.

## If something is wrong

1. A vehicle is not in the list: check the search, the filters and the "Disposed" tab.
2. Mileage is not updating: the driver has to enter it in the app or in Telegram. Remind them or update it
   yourself.

## For the fleet owner

Keeping track of a taxi fleet's vehicles is more than a list of plate numbers: mileage, documents, downtime, the
condition after every shift. In Garage24 all of this is in one place. You see who is on which vehicle, when the
insurance runs out, how many days a vehicle stood at the service station, and condition photos at handover help
settle disputes with drivers.

**Can I upload vehicles from Excel?** Yes, with the "Import" button in the list.

**Does the dashboard remind me about insurance?** In "Documents", those that expire in less than 30 days are marked
separately.

**How much does it cost?** The start is free, after that you pay for actual use: a subscription fee and only active
vehicles. The details are on the [pricing](https://g24.com.ua/en/pricing) page.

[Try Garage24 in your fleet](https://g24.com.ua/en/pricing)
