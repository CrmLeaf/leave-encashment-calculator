<?php

declare(strict_types=1);

namespace Crmleaf\Payroll\Tools\LeaveEncashmentCalculator\Http\Requests;

use Crmleaf\Payroll\Money;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the wire input for Leave Encashment Calculator and turns it into named arguments
 * for Crmleaf\Payroll\Calculators\LeaveEncashmentCalculator::calculate().
 *
 * Optional fields that were not sent are left out of the payload entirely
 * rather than passed as null, so the calculator's own documented defaults apply
 * and there is exactly one place each default is written down.
 */
final class LeaveEncashmentCalculatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        if (!$this->submitted()) {
            return [];
        }

        return [
            'average_monthly_salary' => ['required', 'numeric', 'min:0'],
            'leave_days_encashed' => ['required', 'integer', 'min:0', 'max:1000'],
            'years_of_service' => ['required', 'integer', 'min:0', 'max:60'],
            'government_employee' => ['nullable', 'boolean'],
            'during_service' => ['nullable', 'boolean'],
            'exemption_already_claimed' => ['nullable', 'numeric', 'min:0'],
            'as_of' => ['nullable', 'date'],
        ];
    }

    /**
     * Named arguments for LeaveEncashmentCalculator::calculate().
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        /** @var array<string, mixed> $input */
        $input = $this->validated();

        $payload = [
            'averageMonthlySalary' => Money::fromRupees((float) $input['average_monthly_salary']),
            'leaveDaysEncashed' => (int) $input['leave_days_encashed'],
            'yearsOfService' => (int) $input['years_of_service'],
        ];

        if (array_key_exists('government_employee', $input) && $input['government_employee'] !== null) {
            $payload['governmentEmployee'] = (bool) $input['government_employee'];
        }

        if (array_key_exists('during_service', $input) && $input['during_service'] !== null) {
            $payload['duringService'] = (bool) $input['during_service'];
        }

        if (array_key_exists('exemption_already_claimed', $input) && $input['exemption_already_claimed'] !== null) {
            $payload['exemptionAlreadyClaimed'] = Money::fromRupees((float) $input['exemption_already_claimed']);
        }

        if (array_key_exists('as_of', $input) && $input['as_of'] !== null) {
            $payload['asOf'] = new \DateTimeImmutable((string) $input['as_of']);
        }

        return $payload;
    }

    /**
     * A bare GET renders an empty form; everything else is a submission.
     */
    public function submitted(): bool
    {
        return $this->isMethod('post') || $this->expectsJson() || $this->query->count() > 0;
    }
}
