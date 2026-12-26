---
title: Earnings reports
description: How to see driver earnings for a day, week or month in the Garage24 dashboard, what the amount to pay is made of, and how to export the report to Excel.
---

# Earnings reports

"Driver earnings" shows how much each driver earned over a period and how much the fleet has to pay them. Uklon
trips come in by themselves; manual trips, bonuses, fines and expenses are added from the dashboard, the app or
Telegram. Open "Finance", then "Driver earnings".

## Report for a period

![](screen:help-earnings)

1. Choose "Day", "Week" or "Month" and move through periods with the arrows. Set a different range with the
   calendar button.
2. The green "Uklon data: online" label means Uklon trips are up to date.
3. Each row is one driver. The main column is "To pay": this is how much the fleet owes the driver for the period.
   A minus means the driver owes the fleet.
4. To the right are Uklon trips and manual trips, the driver's percentage, tips, expenses and debts.

The "Export to Excel" button downloads the report to pass on to an accountant or to keep. Click "How does it
work?" to see all the formulas.

## What the amount is made of

Click a driver to open the "Detailed calculation":

![](screen:help-earnings-details)

1. **Earnings from trips**: the trip total without tips, multiplied by the driver's percentage.
2. **Salary**: earnings plus bonuses, minus fines, plus tips. The driver gets tips in full.
3. **To pay**: salary minus the cash the driver has already received, plus their expenses on the vehicle, minus
   debt repayments.

## A worked example

A driver works on 50% for a week. The figures are made up, but they are calculated the same way as in the
dashboard:

1. Uklon trips after the Uklon commission came to 20,000 UAH, of which 1,000 UAH is tips. From trips, the driver
   gets: (20,000 − 1,000) × 50% = 9,500 UAH.
2. A bonus of 500 UAH, a fine of 200 UAH, tips of 1,000 UAH in full. Salary: 9,500 + 500 − 200 + 1,000 = 10,800 UAH.
3. The driver has already taken 6,000 UAH in cash from passengers and spent 400 UAH on a car wash and washer fluid.
   Another 1,000 UAH went towards repaying a debt.
4. To pay: 10,800 − 6,000 + 400 − 1,000 = 4,200 UAH.

If the driver mostly took cash fares, the amount can come out negative. Then it is not the fleet that owes the
driver, but the driver who owes the fleet.

## Cash, manual trips and compensation

1. **Uklon cash.** The dashboard sees how much cash the driver took on Uklon trips and deducts it from the payout
   by itself.
2. **Manual trips** are orders outside Uklon where the driver was paid in hand. They count both towards earnings
   (at the driver's percentage) and towards the cash the driver already has.
3. **Uklon compensation and bonuses** are already included in the Uklon total. There is no need to add them
   separately.
4. **The driver's expenses** on the vehicle (fuel, car wash, small repairs) are paid back by the fleet: they are
   added to the payout. The driver enters them in the app or in Telegram, and you see them in
   "[Driver records](/en/help/records)".

## A typical payout cycle

1. **On payday**, open "Week" (or whatever period you pay for) and check the "Uklon data: online" label.
2. **Go through the minuses and large amounts.** Open the detailed calculation and see where the figure comes
   from.
3. **Add what was forgotten**: bonuses, fines, manual trips. The amount is recalculated straight away.
4. **Export to Excel** and save it as the period's result. The same file is handy to pass on to the accountant.

## Add a trip, bonus or fine

Hover over the manual trips, bonuses or fines cell in a driver's row and click "+". The amount is included in "To
pay" straight away.

## If something is wrong

1. No Uklon trips: the label above the table is not "online". Wait a few minutes and refresh the page. If that does
   not help, check the connection in "Uklon integration".
2. A driver is missing from the report: in that period they had no trips, bonuses, fines, expenses or debt
   repayments.
3. The driver's percentage is wrong: it is the same for the whole fleet and is set in "Economics", then "Settings".
   A change takes effect from the date you set there, so earlier periods are calculated at the old percentage.

## For the fleet owner

Calculating taxi driver pay usually takes hours: export the trips from Uklon, reconcile the cash, add fines and
expenses, apply the percentage. In Garage24, taxi fleet driver earnings are calculated by themselves: Uklon trips
arrive automatically, cash is deducted, expenses are paid back, and "To pay" is visible for every driver for a day,
week or month. The formulas are open, so any figure can be explained to the driver.

**Can I change the driver's percentage?** Yes, in the economics settings, from the date you need. Earlier periods
stay at the old percentage.

**Is cash taken into account?** Yes, Uklon cash and manual trips are deducted from the payout automatically.

**How much does it cost?** The start is free, after that you pay for actual use: a subscription fee and only active
vehicles. The details are on the [pricing](https://g24.com.ua/en/pricing) page.

[Try Garage24 in your fleet](https://g24.com.ua/en/pricing)
