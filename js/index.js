/*
 * @crmleaf/leave-encashment-calculator - a re-export, not a reimplementation.
 *
 * The arithmetic lives once, in @crmleaf/payroll-js, so a slab change cannot
 * land in one package and miss another. This package exists so a project that
 * only wants Leave Encashment Calculator can install only Leave Encashment Calculator and still get the
 * identical function it would have got from the suite.
 */

export { leaveEncashment, leaveEncashment as calculate, Money } from '@crmleaf/payroll-js';

export { leaveEncashment as default } from '@crmleaf/payroll-js';
