---
title: Vehicle maintenance
description: How to keep track of fleet maintenance in the Garage24 dashboard: what is overdue, how to record a service visit, maintenance rules and mechanics' drafts.
---

# Vehicle maintenance

The dashboard works out by itself when each vehicle is due for service: by mileage and by the date of the last
service. Your job is to see what is coming up, send vehicles to the service station on time and record what was
done.

## What needs attention

Home has an "Overdue service" card: vehicles and jobs whose deadline has passed. Click "All" to open the full list
in "Reports", on the "Maintenance" tab.

There, each vehicle has its own jobs with a status:

1. "Overdue": the deadline has passed, the vehicle needs to go in.
2. "Critical" or "Warning": the deadline is close, plan a visit.
3. "OK": everything is fine.

Click a vehicle to see how many kilometres or days are left before each job.

![](screen:help-maintenance-report)

So that nobody is put on a vehicle while it is at the service station, mark the service in the
[work schedule](/en/help/schedule).

## Record a service visit

Open "Vehicles", then "Maintenance", and click "Add maintenance record".

![](screen:help-maintenance-add)

1. Choose the vehicle. The current mileage is filled in; correct it to the mileage on the day of the service.
2. Say where the work was done: start typing the name of the service station and pick it from the list.
3. Under "Work done", choose scheduled maintenance or a repair, the type of job and the cost. Add more jobs with
   the "Add work" button.
4. Attach the receipt or work order if you have one, and click "Save visit".

From this record the dashboard starts counting down to the next service of the same kind.

## The log

"Maintenance" collects all visits: vehicle, jobs, mileage, date and cost.

![](screen:help-maintenance-list)

A mechanic can record a service in the staff app, even as just a photo. Such a record appears here with the status
"Draft". Open the record's menu on the right, click "Complete draft", and add the jobs and the cost.

## Maintenance rules

Which jobs to do and how often is set up once by the administrator: "Vehicles", then "Settings", the
"Maintenance rules" tab.

![](screen:help-maintenance-rules)

Each job has an interval in kilometres, years or both, and the engine type it applies to. For example, replacing
the LPG filter only counts for vehicles running on gas.

## How the dashboard counts deadlines

For each job in the rules, the dashboard takes the last visit where it was done and adds the interval. Whichever
comes first, the kilometres or the date, is the deadline.

1. **"Warning"** appears when 1,000 km or 30 days are left before the deadline. Time to book the service station.
2. **"Critical"**: 500 km or 7 days are left. The vehicle should go in this week.
3. **"Overdue"**: the deadline has passed. Every day of driving like this raises the risk of a more expensive repair.

That is why the vehicle's mileage needs to be fresh. If it has not been updated for a long time, the dashboard
assumes the vehicle has hardly been driven, and the service deadline "moves" further away.

## A typical week

1. **Monday.** Open "Reports", the "Maintenance" tab. Plan everything red and orange for the week and book the
   service station.
2. **When a vehicle goes in for service.** Put "Maintenance" in the [schedule](/en/help/schedule) for that day, so
   the driver knows the vehicle is taken.
3. **After the service.** Record the visit the same day, with mileage, jobs and price. Attach the photo of the
   receipt right away; later nobody will find it.
4. **Mechanics' drafts.** Once a day, look through the log and complete the drafts, so deadlines are counted from
   them.

## Tip: record the price

The cost in a maintenance record is optional, but without it you will not see how much each vehicle costs to keep.
When prices are recorded, it is easy to spot a vehicle that "eats" more than the others and decide whether it is
worth keeping in the fleet.

## If something is wrong

1. A vehicle is missing from the report: check that it has a mileage and an active status.
2. A service deadline looks wrong: check that the last visit was recorded with the right mileage and date.

## For the fleet owner

Fleet maintenance tracking usually depends on the mechanic's memory and notes in a notebook: something gets
missed, and instead of a timing belt the fleet pays for an engine repair. In Garage24 the maintenance rules are set
once, and the dashboard reminds you by itself which vehicle needs what, by mileage and by date. You see every
service visit, job and expense for each vehicle, and the mechanic records maintenance from a phone in the staff
app.

**Can I set my own maintenance rules?** Yes. Intervals in kilometres and years, separately for petrol, diesel or
gas.

**Does the mechanic see what to do?** Yes, in the staff app, and records the work done there too.

**How much does it cost?** The start is free, after that you pay for actual use: a subscription fee and only active
vehicles. The details are on the [pricing](https://g24.com.ua/en/pricing) page.

[Try Garage24 in your fleet](https://g24.com.ua/en/pricing)
