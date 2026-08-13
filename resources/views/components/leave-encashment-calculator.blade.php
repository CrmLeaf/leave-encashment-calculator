@props([
    'action' => null,
    'method' => 'post',
    'defaults' => [],
    'input' => [],
    'result' => null,
    'error' => null,
    'heading' => 'Leave Encashment Calculator',
    'tagline' => 'Encash unused earned leave at separation with the 10(10AA) exemption.',
    'showWorking' => true,
])

<section class="crmleaf-tool crmleaf-tool--leave-encashment-calculator" data-crmleaf-tool="leave-encashment-calculator">
    <header class="crmleaf-tool__header">
        <h2 class="crmleaf-tool__heading">{{ $heading }}</h2>
        <p class="crmleaf-tool__tagline">{{ $tagline }}</p>
    </header>

    @if ($error)
        <p class="crmleaf-tool__error" role="alert">{{ $error }}</p>
    @endif

    <form class="crmleaf-tool__form"
          method="{{ strtolower($method) === 'get' ? 'get' : 'post' }}"
          action="{{ $action }}"
          data-crmleaf-form>
        @if (strtolower($method) !== 'get')
            @csrf
        @endif

        <label class="crmleaf-field">
            <span>Average monthly salary (basic + DA)</span>
            <input type="number" step="0.01" min="0" inputmode="decimal" name="average_monthly_salary" value="{{ old('average_monthly_salary', $input['average_monthly_salary'] ?? ($defaults['average_monthly_salary'] ?? '')) }}" required>
            <small>The average of the ten months immediately preceding retirement.</small>
        </label>

        <label class="crmleaf-field">
            <span>Leave days encashed</span>
            <input type="number" step="1" inputmode="numeric" name="leave_days_encashed" value="{{ old('leave_days_encashed', $input['leave_days_encashed'] ?? ($defaults['leave_days_encashed'] ?? '')) }}" required>
        </label>

        <label class="crmleaf-field">
            <span>Completed years of service</span>
            <input type="number" step="1" inputmode="numeric" name="years_of_service" value="{{ old('years_of_service', $input['years_of_service'] ?? ($defaults['years_of_service'] ?? '')) }}" required>
        </label>

        <label class="crmleaf-field crmleaf-field--bool">
            <input type="hidden" name="government_employee" value="0">
            <input type="checkbox" name="government_employee" value="1" @checked(old('government_employee', $input['government_employee'] ?? ($defaults['government_employee'] ?? false)))>
            <span>Central or state government employee</span>
            <small>Fully exempt, with no ceiling at all.</small>
        </label>

        <label class="crmleaf-field crmleaf-field--bool">
            <input type="hidden" name="during_service" value="0">
            <input type="checkbox" name="during_service" value="1" @checked(old('during_service', $input['during_service'] ?? ($defaults['during_service'] ?? false)))>
            <span>Encashed while still in service</span>
            <small>Encashment during service is fully taxable; the exemption is a separation relief.</small>
        </label>

        <label class="crmleaf-field">
            <span>Exemption already claimed from earlier employers</span>
            <input type="number" step="0.01" min="0" inputmode="decimal" name="exemption_already_claimed" value="{{ old('exemption_already_claimed', $input['exemption_already_claimed'] ?? ($defaults['exemption_already_claimed'] ?? '')) }}">
            <small>The ₹25 lakh ceiling is a lifetime one, not a per-employer one.</small>
        </label>

        <label class="crmleaf-field">
            <span>Rates as on</span>
            <input type="date" name="as_of" value="{{ old('as_of', $input['as_of'] ?? ($defaults['as_of'] ?? '')) }}">
        </label>

        <input type="hidden" name="tool" value="leave-encashment-calculator">

        <div class="crmleaf-tool__actions">
            <button type="submit" class="crmleaf-tool__submit">Calculate</button>
        </div>
    </form>

    {{-- The client-side path writes its answer here; the server-side path fills it below. --}}
    <div class="crmleaf-tool__output" data-crmleaf-output hidden></div>

    @if ($result)
        <div class="crmleaf-tool__result">
            <p class="crmleaf-tool__explain"><code>{{ $result->explain() }}</code></p>

            <table class="crmleaf-tool__figures">
                <tbody>
                @foreach ($result->toArray() as $key => $value)
                    @continue(is_array($value) || str_ends_with((string) $key, '_formatted'))
                    <tr>
                        <th scope="row">{{ ucfirst(str_replace('_', ' ', (string) $key)) }}</th>
                        <td>{{ $result->toArray()[$key.'_formatted'] ?? (is_bool($value) ? ($value ? 'Yes' : 'No') : $value) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            @if ($showWorking && count($result->steps()))
                <details class="crmleaf-tool__working" open>
                    <summary>How this was worked out</summary>
                    <ol>
                        @foreach ($result->steps() as $step)
                            <li>
                                <span class="crmleaf-step__label">{{ $step->label }}</span>
                                @if ($step->amount)
                                    <span class="crmleaf-step__amount">{{ $step->amount->format() }}</span>
                                @endif
                                @if ($step->formula)
                                    <code class="crmleaf-step__formula">{{ $step->formula }}</code>
                                @endif
                                @if ($step->citation)
                                    <small class="crmleaf-step__citation">{{ $step->citation }}</small>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </details>
            @endif

            @if (count($result->citations()))
                <ul class="crmleaf-tool__citations">
                    @foreach ($result->citations() as $citation)
                        <li>{{ $citation }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif
</section>
