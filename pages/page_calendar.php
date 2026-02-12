<?php
session_start();
require_once __DIR__ . '/../database/booking_queries.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: page_login.php?error=login_required');
    exit;
}

$page_title = "Calendário";
include_once '../includes/header.php';

// Get slots organized by day and hour
$slotsByDay = getSlotsByDayAndHour();

// Define time slots to display
$timeSlots = ['09:00:00', '10:00:00', '11:00:00', '14:00:00', '15:00:00', '16:00:00', '17:00:00'];
$dayNames = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'];

// Get success/error messages
$success_msg = '';
$error_msg = '';

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'booking_created':
            $success_msg = 'Marcaçao criada com sucesso!';
            break;
        case 'booking_cancelled':
            $success_msg = 'Marcaçao cancelada com sucesso!';
            break;
        case 'login_success':
            $success_msg = 'Login realizado com sucesso!';
            break;
    }
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'slot_unavailable':
            $error_msg = 'Este horário não está disponível.';
            break;
        case 'invalid_slot':
            $error_msg = 'Horário inválido.';
            break;
    }
}
?>

<div class="main-content">
    <div class="container">
        <div class="calendar-container">
            <!-- Success/Error Messages -->
            <?php if ($success_msg): ?>
                <div class="auto-hide-message" style="padding: calc(var(--spacing-unit) * 1); background-color: #4CAF50; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); text-align: center;">
                    <?php echo htmlspecialchars($success_msg); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_msg): ?>
                <div class="auto-hide-message" style="padding: calc(var(--spacing-unit) * 1); background-color: #f44336; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); text-align: center;">
                    <?php echo htmlspecialchars($error_msg); ?>
                </div>
            <?php endif; ?>
            
            <div class="calendar-header">
                <h1 class="calendar-title">Calendário de Marcações</h1>
                <button class="btn btn-primary btn-large" onclick="document.getElementById('booking-form').scrollIntoView({behavior: 'smooth'})">
                    Marcar Consulta
                </button>
            </div>
            
            <div class="booking-cta">
                <p style="font-size: 1.1rem; color: var(--gray-dark);">
                    Veja todos os horários disponíveis de relance. Selecione um slot livre para marcar.
                </p>
            </div>
            
            <!-- Week View -->
            <div class="week-view">
                <?php foreach ($dayNames as $dayName): ?>
                    <div class="day-header"><?php echo $dayName; ?></div>
                <?php endforeach; ?>
            </div>
            
            <!-- Time Slots Grid -->
            <div class="time-slots">
                <?php foreach ($timeSlots as $time): ?>
                    <?php for ($day = 0; $day < 7; $day++): ?>
                        <?php
                        $slot = $slotsByDay[$day][$time] ?? null;
                        $raw_status = $slot ? $slot['status'] : 'occupied';
                        $appointment_id = $slot ? $slot['id'] : null;
                        $slot_user_id = $slot ? (int)$slot['user_id'] : null;
                        $current_user_id = (int)$_SESSION['user_id'];
                        
                        // Determine display status
                        // If confirmed but not by current user, show as occupied
                        if ($raw_status === 'confirmed' && $slot_user_id !== $current_user_id) {
                            $display_status = 'occupied';
                            $is_my_booking = false;
                        } else {
                            $display_status = $raw_status;
                            $is_my_booking = ($raw_status === 'confirmed' && $slot_user_id === $current_user_id);
                        }
                        
                        $statusClass = 'slot-' . $display_status;
                        $statusText = [
                            'free' => 'Livre',
                            'occupied' => 'Ocupado',
                            'confirmed' => 'Confirmado'
                        ][$display_status];
                        
                        $timeDisplay = substr($time, 0, 5); // HH:MM format
                        ?>
                        <div class="slot <?php echo $statusClass; ?>" 
                             <?php if ($display_status === 'free'): ?>
                                 onclick="selectSlot(this, <?php echo $day; ?>, '<?php echo $time; ?>')"
                             <?php elseif ($is_my_booking): ?>
                                 onclick="cancelBooking(<?php echo $appointment_id; ?>)"
                                 title="Clique para cancelar"
                             <?php endif; ?>
                             data-day="<?php echo $day; ?>"
                             data-hour="<?php echo $time; ?>"
                             data-appointment-id="<?php echo $appointment_id ?? ''; ?>">
                            <div class="slot-time"><?php echo $timeDisplay; ?></div>
                            <div class="slot-status"><?php echo $statusText; ?></div>
                            <?php if ($is_my_booking): ?>
                                <div style="font-size: 0.75rem; margin-top: 4px; color: var(--confirmed);">(Minha marcação)</div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- Booking Form -->
            <div id="booking-form" style="margin-top: calc(var(--spacing-unit) * 4); padding: calc(var(--spacing-unit) * 3); background-color: var(--gray-light); border-radius: var(--border-radius);">
                <h2 style="margin-bottom: calc(var(--spacing-unit) * 2);">Marcar Consulta</h2>
                <form action="../actions/action_create_booking.php" method="POST" id="bookingForm">
                    <input type="hidden" name="day_of_week" id="selected_day" required>
                    <input type="hidden" name="hour" id="selected_hour" required>
                    
                    <div class="form-group">
                        <label for="notes">Notas (opcional)</label>
                        <textarea name="notes" id="notes" rows="3" style="width: 100%; padding: calc(var(--spacing-unit) * 0.75); border: 2px solid var(--gray-medium); border-radius: var(--border-radius); font-family: 'Roboto', sans-serif; font-size: 1rem;" placeholder="Adicione alguma informação relevante sobre a consulta..."></textarea>
                    </div>
                    
                    <div id="selected-slot-info" style="padding: calc(var(--spacing-unit) * 1); background-color: var(--white); border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 1.5); display: none;">
                        <strong>Horário selecionado:</strong> <span id="selected-slot-text"></span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large" id="submit-btn" disabled style="width: 100%;">
                        Confirmar Marcação
                    </button>
                </form>
            </div>
            
            <!-- Legend -->
            <div style="margin-top: calc(var(--spacing-unit) * 3); padding: calc(var(--spacing-unit) * 2); background-color: var(--gray-light); border-radius: var(--border-radius);">
                <h3 style="margin-bottom: calc(var(--spacing-unit) * 1);">Legenda:</h3>
                <div style="display: flex; gap: calc(var(--spacing-unit) * 2); flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: calc(var(--spacing-unit) * 0.5);">
                        <div style="width: 20px; height: 20px; background-color: rgba(63, 167, 214, 0.1); border: 2px solid var(--primary-blue); border-radius: 4px;"></div>
                        <span>Livre - Disponível para marcação</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: calc(var(--spacing-unit) * 0.5);">
                        <div style="width: 20px; height: 20px; background-color: rgba(255, 152, 0, 0.1); border: 2px solid var(--occupied); border-radius: 4px;"></div>
                        <span>Ocupado - Não disponível</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: calc(var(--spacing-unit) * 0.5);">
                        <div style="width: 20px; height: 20px; background-color: rgba(33, 150, 243, 0.1); border: 2px solid var(--confirmed); border-radius: 4px;"></div>
                        <span>Confirmado - Marcação confirmada (clique para cancelar)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Selected slot data
let selectedSlot = null;

// Select a slot for booking
function selectSlot(element, day, hour) {
    // Remove previous selection
    document.querySelectorAll('.slot-free').forEach(slot => {
        slot.style.transform = '';
        slot.style.boxShadow = '';
    });
    
    // Highlight selected slot
    element.style.transform = 'scale(1.05)';
    element.style.boxShadow = '0 6px 16px rgba(63, 167, 214, 0.4)';
    
    // Store selection
    selectedSlot = { day: day, hour: hour, element: element };
    
    // Update form
    document.getElementById('selected_day').value = day;
    document.getElementById('selected_hour').value = hour;
    
    // Show selected slot info
    const dayNames = ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado', 'Domingo'];
    const timeDisplay = hour.substring(0, 5);
    document.getElementById('selected-slot-text').textContent = dayNames[day] + ' às ' + timeDisplay;
    document.getElementById('selected-slot-info').style.display = 'block';
    
    // Enable submit button
    document.getElementById('submit-btn').disabled = false;
    
    // Scroll to form
    setTimeout(() => {
        document.getElementById('booking-form').scrollIntoView({behavior: 'smooth', block: 'nearest'});
    }, 100);
}

// Cancel booking
function cancelBooking(appointmentId) {
    if (confirm('Tem a certeza que deseja cancelar esta marcação?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '../actions/action_cancel_booking.php';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'appointment_id';
        input.value = appointmentId;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// Auto-hide messages after 6 seconds
document.addEventListener('DOMContentLoaded', function() {
    const messages = document.querySelectorAll('.auto-hide-message');
    messages.forEach(function(message) {
        setTimeout(function() {
            message.style.transition = 'opacity 0.5s ease-out';
            message.style.opacity = '0';
            setTimeout(function() {
                message.style.display = 'none';
            }, 500);
        }, 6000); // 6 seconds
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>
