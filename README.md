# Leave Encashment Calculator

Encash unused earned leave at separation with the 10(10AA) exemption.

Encashes unused earned leave at separation and works out how much of it escapes tax, including the lifetime cap that counts exemptions already claimed from earlier employers.

One of the [CRMLeaf payroll tools](https://github.com/crmleaf). The arithmetic
and the dated statutory rate tables live in
[`crmleaf/payroll-core`](https://github.com/crmleaf/payroll-core); this package is
the thin skin that makes one calculator installable, mountable and embeddable on
its own.

> [!TIP]
> **Nothing to install to try it.** [Leave Encashment Calculator on INDPayroll](https://www.indpayroll.com/free-tools/leave-encashment-calculator?utm_source=github&utm_medium=referral&utm_campaign=payroll-tools)
> is this calculator, hosted and free, and
> [all fifteen tools](https://www.indpayroll.com/free-tools?utm_source=github&utm_medium=referral&utm_campaign=payroll-tools) are there. Install the package when you want
> it inside your own application.

> [!NOTE]
> A wrong figure or an out-of-date rate is almost always a
> [`payroll-core`](https://github.com/crmleaf/payroll-core/issues) matter, since
> that is where the tables live. Anything about this tool's routes, views or
> browser asset belongs here.

## Install

**Composer** - Laravel auto-discovers the service provider, so this is the whole
setup:

```bash
composer require crmleaf/leave-encashment-calculator
```

> [!NOTE]
> Not on Packagist yet. Until it is, point Composer at the two repositories in
> **your own project's** `composer.json` and the same `require` works, because
> Composer reads the tags:
>
> ```json
> "repositories": [
>     { "type": "vcs", "url": "https://github.com/crmleaf/leave-encashment-calculator.git" },
>     { "type": "vcs", "url": "https://github.com/crmleaf/payroll-core.git" }
> ]
> ```
>
> Both entries are needed, and they have to be in the root project: Composer
> ignores a `repositories` block inside an installed dependency, so listing only
> this package will not resolve `crmleaf/payroll-core`.

**npm** - the same calculation, re-exported from `@crmleaf/payroll-js` so you can
install this one tool and nothing else:

```bash
npm install @crmleaf/leave-encashment-calculator
```

> [!NOTE]
> Not on npm yet either. The script-tag route below needs no registry and works
> today. Installing this package straight from git will not resolve
> `@crmleaf/payroll-js`, for the same reason as above.

**A plain script tag** - no build step, no bundler, no server. Build the browser
bundle once and serve the file yourself:

```html
<script src="/js/payroll.min.js"></script>
<script>
const result = CrmleafPayroll.leaveEncashment({
  averageMonthlySalary: 60000,
  leaveDaysEncashed: 90,
  yearsOfService: 12,
});
console.log(result.explain);
</script>
```

`payroll.min.js` is the single-file browser build. Get it by running
`npm run build` in [`@crmleaf/payroll-js`][js] and copying `dist/payroll.min.js`
into whatever your site serves as static assets.

> A hosted CDN build is coming soon, which will reduce this to a single URL.
> Serving the file yourself works today and keeps working afterwards - it is the
> only option that needs no third-party request, so plenty of projects will want
> to stay on it.

### See it working first

`demo/index.html` in this repository is a working copy of Leave Encashment Calculator in one file:
the form, the calculation and the working, with no build step and no server. Drop
`payroll.min.js` beside it and open it from disk.

```bash
cp /path/to/payroll-js/dist/payroll.min.js demo/
open demo/index.html
```

Nothing on that page reaches the network, which is the point: it is a calculator
people paste salary figures into.

## Use it

**Plain PHP**, no framework and no container:

```php
use Crmleaf\Payroll\Calculators\LeaveEncashmentCalculator;
use Crmleaf\Payroll\Money;

$result = (new LeaveEncashmentCalculator())->calculate(
    averageMonthlySalary: Money::fromRupees(60_000),
    leaveDaysEncashed: 90,
    yearsOfService: 12,
);

echo $result->explain();      // the formula with the real operands in it
echo $result->workings();     // every step, one per line, with its citation
print_r($result->toArray());  // snake_case, ready for JSON
```

**Laravel** - resolve it from the container, or type-hint it anywhere:

```php
use Crmleaf\Payroll\Calculators\LeaveEncashmentCalculator;

public function show(LeaveEncashmentCalculator $calculator)
{
    return $calculator->calculate(
        averageMonthlySalary: Money::fromRupees(60_000),
        leaveDaysEncashed: 90,
        yearsOfService: 12,
    )->toArray();
}
```

**Blade** - one component, no controller:

```blade
<x-crmleaf::leave-encashment-calculator />
```

**HTTP** - off by default. Publish the config and turn the route on:

```bash
php artisan vendor:publish --tag=leave-encashment-calculator-config
```

```php
// config/leave-encashment-calculator.php
'route' => ['enabled' => true, 'prefix' => 'tools'],
```

```bash
curl -X POST https://example.test/tools/leave-encashment-calculator \
  -H 'Content-Type: application/json' \
  -H 'Accept: application/json' \
  -d '{"average_monthly_salary":60000,"leave_days_encashed":90,"years_of_service":12}'
```

The JSON response carries the figures, the working and the statutory citations:

```json
{
  "tool": "leave-encashment-calculator",
  "data": { "…": "every figure, snake_case, with a *_formatted twin" },
  "explain": "the formula with the real operands substituted",
  "working": [{ "label": "…", "amount": 0, "formula": "…", "citation": "…" }],
  "citations": ["…"]
}
```

**JavaScript**:

```js
import { leaveEncashment } from '@crmleaf/leave-encashment-calculator';

const result = leaveEncashment({
  averageMonthlySalary: 60000,
  leaveDaysEncashed: 90,
  yearsOfService: 12,
});
```

## No server needed

The maths here is arithmetic over versioned rate tables, so it runs anywhere.
The published asset binds the markup and computes in the browser:

```bash
php artisan vendor:publish --tag=leave-encashment-calculator-assets
```

```html
<section data-crmleaf-tool="leave-encashment-calculator">
  <form data-crmleaf-form> … </form>
  <div data-crmleaf-output hidden></div>
</section>

<script src="/js/payroll.min.js"></script>
<script src="/vendor/leave-encashment-calculator/leave-encashment-calculator.js"></script>
```

If the browser build is absent the script does nothing and the form posts to the
server instead, so the page works either way.

## Inputs

| Field | Type | Required | Default | Notes |
|-------|------|----------|---------|-------|
| `average_monthly_salary` | money (₹) | Yes | `60000` | The average of the ten months immediately preceding retirement. |
| `leave_days_encashed` | integer | Yes | `90` |  |
| `years_of_service` | integer | Yes | `12` |  |
| `government_employee` | boolean | No | `false` | Fully exempt, with no ceiling at all. |
| `during_service` | boolean | No | `false` | Encashment during service is fully taxable; the exemption is a separation relief. |
| `exemption_already_claimed` | money (₹) | No | - | The ₹25 lakh ceiling is a lifetime one, not a per-employer one. |
| `as_of` | date (YYYY-MM-DD) | No | - |  |

Optional fields you leave out are omitted from the call entirely, so the
calculator's own documented defaults apply.

Every figure here rests on a statutory rate, so the call takes `as_of`. Set it
and the calculation runs on the rates in force on that date, which is what makes
a prior year recomputable rather than merely rememberable.

## Statutory basis

Income-tax Act 1961, section 10(10AA) - fully exempt for a government employee, and for everyone else the least of four figures, against a lifetime exemption ceiling of ₹25 lakh.

Rates are data, not code: they live in dated tables with a cited source in
`crmleaf/payroll-core`, so a rate change is a new dated entry rather than an edit
to a constant.

> [!IMPORTANT]
> This package implements our reading of the applicable statutes and is provided
> without warranty. It is a calculation library, not tax advice. Verify against
> your own compliance obligations before relying on the output for statutory
> filing.

## Publishing

| Tag | Publishes |
|-----|-----------|
| `leave-encashment-calculator-config` | `config/leave-encashment-calculator.php` |
| `leave-encashment-calculator-views` | `resources/views/vendor/leave-encashment-calculator` |
| `leave-encashment-calculator-assets` | `public/vendor/leave-encashment-calculator` |

## Licence

[MIT](LICENSE) © CRMLeaf. Use it commercially, embed it, fork it.

[js]: https://github.com/crmleaf/payroll-js
