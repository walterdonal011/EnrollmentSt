# Treasury Payment Integration

## Overview
The enrollment system has been prepared for treasury payment integration. Students are not officially enrolled until payment is verified through the treasury system.

## Enrollment Flow
1. **Pre-enrollment** → Status: `pending`
2. **Registrar/Admin Approval** → Status: `approved` (Payment Required)
3. **Payment Processing** → Status: `approved` (Payment Pending)
4. **Payment Verification** → Status: `active` (Officially Enrolled)

## Database Tables

### `treasury_payments`
Stores payment records from the treasury system:
- `enrollment_id` - Links to enrollment_certificate
- `student_number` - Student identifier
- `payment_type` - 'full_payment' or 'installment'
- `payment_amount` - Amount paid
- `payment_status` - 'pending', 'completed', 'failed', 'cancelled'
- `transaction_reference` - Treasury transaction ID
- `payment_date` - When payment was made

### `payment_schedules`
Stores installment payment schedules:
- `enrollment_id` - Links to enrollment_certificate
- `total_amount` - Total amount to be paid
- `installment_amount` - Amount per installment
- `total_installments` - Number of installments
- `payment_interval` - 'monthly', 'quarterly', 'semester'

### `payment_installments`
Stores individual installment records:
- `payment_schedule_id` - Links to payment_schedule
- `installment_number` - Which installment (1, 2, 3, etc.)
- `amount` - Amount for this installment
- `due_date` - When payment is due
- `status` - 'pending', 'paid', 'overdue', 'cancelled'

## API Endpoints

### Payment Verification
**Endpoint:** `handlers/verify_payment.php`

**Method:** POST

**Parameters:**
```json
{
  "enrollment_id": 123,
  "student_number": "2021-0001",
  "payment_amount": 25000.00,
  "payment_type": "full_payment",
  "transaction_reference": "TXN-2025-001",
  "payment_status": "completed"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Payment verified successfully",
  "payment_id": 456,
  "enrollment_id": 123,
  "total_paid": 25000.00,
  "total_fee": 25000.00,
  "payment_status": "paid",
  "enrollment_status": "active",
  "is_fully_paid": true
}
```

## Integration Steps

### 1. Treasury System Setup
When a student makes payment in the treasury system:

1. Process the payment
2. Call the verification endpoint
3. Update enrollment status automatically

### 2. Payment Verification
The verification endpoint will:
- Record the payment in `treasury_payments`
- Calculate total amount paid
- Update enrollment payment status
- Activate enrollment if fully paid
- Log all actions

### 3. Student Experience
- Students see payment status in their dashboard
- Approved enrollments show "Payment Required"
- Only fully paid enrollments become "Officially Enrolled"

## Status Indicators

### Enrollment Status
- **Pending** - Awaiting staff/admin approval
- **Approved** - Approved but payment required
- **Active** - Officially enrolled (payment verified)
- **Rejected** - Enrollment rejected

### Payment Status
- **Unpaid** - No payment made
- **Partial** - Some payment made
- **Paid** - Full payment completed

## Frontend Integration

### Status Badges
- 🟡 **Pending Approval** - Yellow badge
- 🟠 **Approved - Payment Required** - Orange badge
- 🟢 **Officially Enrolled** - Green badge
- 🔴 **Rejected** - Red badge

### Payment Modal
When students click "Proceed to Enrollment" with approved status:
- Shows payment amount
- Explains payment requirement
- Redirects to treasury payment system

## Security Considerations

1. **API Authentication** - Add API key validation for treasury calls
2. **Transaction Verification** - Verify payment amounts match enrollment fees
3. **Audit Trail** - All payment actions are logged
4. **Data Integrity** - Use database transactions for payment updates

## Future Enhancements

1. **Real-time Payment Updates** - WebSocket integration for live status updates
2. **Payment Reminders** - Automated reminders for pending payments
3. **Payment History** - Detailed payment history for students
4. **Receipt Generation** - Automatic receipt generation after payment
5. **Refund Processing** - Handle payment refunds and enrollment cancellations

## Testing

To test the payment integration:

1. Create a test enrollment with status 'approved'
2. Call the verification endpoint with test payment data
3. Verify enrollment status changes to 'active'
4. Check payment records are created correctly
5. Verify logs are generated properly
