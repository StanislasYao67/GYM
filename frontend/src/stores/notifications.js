import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useNotificationStore = defineStore('notifications', () => {
  const notifications = ref([]);
  const reminders = ref(new Map()); // Pour stocker les rappels programmés
  
  const addNotification = (notification) => {
    const newNotification = {
      id: Date.now() + Math.random(),
      ...notification,
      created_at: new Date(),
      read: false,
      persistent: notification.persistent || false // Les notifications importantes ne disparaissent pas automatiquement
    };
    
    notifications.value.unshift(newNotification);
    
    // Auto-remove after 5 seconds for non-important and non-persistent notifications
    if (!notification.persistent && notification.type !== 'warning' && notification.type !== 'error') {
      setTimeout(() => {
        removeNotification(newNotification.id);
      }, 5000);
    }
    
    // Sauvegarder dans localStorage pour la persistance
    if (notification.persistent) {
      saveToLocalStorage();
    }
    
    return newNotification;
  };
  
  const removeNotification = (id) => {
    const index = notifications.value.findIndex(n => n.id === id);
    if (index > -1) {
      notifications.value.splice(index, 1);
      // Nettoyer les rappels associés
      if (reminders.value.has(id)) {
        clearTimeout(reminders.value.get(id));
        reminders.value.delete(id);
      }
    }
  };
  
  const markAsRead = (id) => {
    const notification = notifications.value.find(n => n.id === id);
    if (notification) {
      notification.read = true;
      saveToLocalStorage();
    }
  };
  
  const markAllAsRead = () => {
    notifications.value.forEach(n => n.read = true);
    saveToLocalStorage();
  };
  
  const clearAll = () => {
    // Annuler tous les rappels
    reminders.value.forEach(timeout => clearTimeout(timeout));
    reminders.value.clear();
    
    notifications.value = [];
    localStorage.removeItem('gym-notifications');
  };
  
  const getUnreadCount = () => {
    return notifications.value.filter(n => !n.read).length;
  };
  
  const saveToLocalStorage = () => {
    const persistentNotifications = notifications.value.filter(n => n.persistent);
    localStorage.setItem('gym-notifications', JSON.stringify(persistentNotifications));
  };
  
  const loadFromLocalStorage = () => {
    const saved = localStorage.getItem('gym-notifications');
    if (saved) {
      try {
        const persistentNotifications = JSON.parse(saved);
        notifications.value.unshift(...persistentNotifications);
      } catch (error) {
        console.error('Erreur lors du chargement des notifications:', error);
      }
    }
  };
  
  // Planifier un rappel persistant
  const scheduleReminder = (booking, reminderTime) => {
    const now = new Date();
    const reminderDate = new Date(reminderTime);
    
    if (reminderDate > now) {
      const timeout = reminderDate - now;
      
      const reminderId = setTimeout(() => {
        notifyBookingReminder(booking);
      }, timeout);
      
      reminders.value.set(booking.id, reminderId);
      
      // Sauvegarder le rappel pour le restaurer après rechargement
      const reminderData = {
        bookingId: booking.id,
        reminderTime: reminderTime,
        scheduledAt: now.toISOString()
      };
      
      let savedReminders = JSON.parse(localStorage.getItem('gym-reminders') || '[]');
      savedReminders.push(reminderData);
      localStorage.setItem('gym-reminders', JSON.stringify(savedReminders));
    }
  };
  
  // Restaurer les rappels au chargement
  const restoreReminders = () => {
    const savedReminders = JSON.parse(localStorage.getItem('gym-reminders') || '[]');
    const now = new Date();
    
    savedReminders.forEach(reminderData => {
      const reminderDate = new Date(reminderData.reminderTime);
      
      if (reminderDate > now) {
        const timeout = reminderDate - now;
        
        const reminderId = setTimeout(() => {
          // Récupérer les détails de la réservation depuis le store
          const booking = { id: reminderData.bookingId };
          notifyBookingReminder(booking);
        }, timeout);
        
        reminders.value.set(reminderData.bookingId, reminderId);
      }
    });
    
    // Nettoyer les anciens rappels
    const activeReminders = savedReminders.filter(r => new Date(r.reminderTime) > now);
    localStorage.setItem('gym-reminders', JSON.stringify(activeReminders));
  };
  
  // Notifications prédéfinies avec personnalisation
  const notifyBookingReminder = (booking) => {
    const userName = booking.user_name || 'Utilisateur';
    return addNotification({
      title: `Rappel de réservation - ${userName}`,
      message: `${userName}, votre réservation pour ${booking.bookable_type === 'App\\Models\\GymClass' ? 'le cours' : "l'équipement"} commence dans 30 minutes`,
      type: 'reminder',
      booking_id: booking.id,
      persistent: false, // Changé à false pour ne pas afficher automatiquement
      userName: userName
    });
  };
  
  const notifyBookingConfirmed = (booking) => {
    const userName = booking.user_name || 'Utilisateur';
    return addNotification({
      title: `Réservation confirmée - ${userName}`,
      message: `${userName}, votre réservation a été confirmée avec succès`,
      type: 'booking',
      booking_id: booking.id,
      persistent: false, // Changé à false
      userName: userName
    });
  };
  
  const notifyMembershipExpiring = (membership) => {
    const userName = membership.user_name || 'Utilisateur';
    return addNotification({
      title: `Abonnement expirant bientôt - ${userName}`,
      message: `${userName}, votre abonnement ${membership.plan} expire dans ${membership.days_until_expiry} jours`,
      type: 'warning',
      membership_id: membership.id,
      persistent: false, // Changé à false - visible seulement dans dropdown
      userName: userName
    });
  };
  
  const notifyNewUserRegistration = (user) => {
    return addNotification({
      title: 'Nouvelle inscription à valider',
      message: `${user.name} (${user.email}) a demandé à s'inscrire et attend la validation d'un administrateur`,
      type: 'warning',
      user_id: user.id,
      userName: user.name,
      persistent: false, // Changé à false - visible seulement dans dropdown
      requiresAction: true,
      actionType: 'user_validation'
    });
  };
  
  // Notification de bienvenue enrichie
  const notifyWelcome = (user) => {
    return addNotification({
      title: `Bienvenue ${user.name} !`,
      message: `Bonjour ${user.name} ! Votre tableau de bord est prêt. Explorez nos fonctionnalités.`,
      type: 'booking',
      userName: user.name,
      persistent: false
    });
  };
  
  // Notification d'annulation
  const notifyBookingCancelled = (booking) => {
    const userName = booking.user_name || 'Utilisateur';
    return addNotification({
      title: `Réservation annulée - ${userName}`,
      message: `${userName}, votre réservation a été annulée avec succès`,
      type: 'warning',
      booking_id: booking.id,
      persistent: false, // Changé à false
      userName: userName
    });
  };
  
  // Notification de mise à niveau d'abonnement
  const notifyMembershipUpgraded = (fromPlan, toPlan, userName) => {
    const name = userName || 'Utilisateur';
    return addNotification({
      title: `Abonnement mis à niveau ! - ${name}`,
      message: `Félicitations ${name} ! Vous êtes passé du plan ${fromPlan} au plan ${toPlan}`,
      type: 'booking',
      persistent: false, // Changé à false
      userName: name
    });
  };
  
  // Notification de validation d'utilisateur
  const notifyUserValidated = (user, status) => {
    if (status === 'approved') {
      return addNotification({
        title: `Compte approuvé - ${user.name}`,
        message: `Félicitations ${user.name} ! Votre compte a été approuvé et vous pouvez maintenant utiliser l'application.`,
        type: 'booking',
        persistent: false, // Changé à false
        userName: user.name
      });
    } else {
      return addNotification({
        title: `Compte rejeté - ${user.name}`,
        message: `${user.name}, votre demande d'inscription a été rejetée. Veuillez contacter l'administrateur.`,
        type: 'error',
        persistent: false, // Changé à false
        userName: user.name
      });
    }
  };
  
  // Notification de promotion administrateur
  const notifyAdminPromotion = (user) => {
    return addNotification({
      title: `Promotion Administrateur - ${user.name}`,
      message: `${user.name}, vous avez été promu administrateur et avez maintenant accès à la gestion des utilisateurs.`,
      type: 'booking',
      persistent: false, // Changé à false
      userName: user.name
    });
  };
  
  // Initialisation
  const initialize = () => {
    loadFromLocalStorage();
    restoreReminders();
  };
  
  return {
    notifications,
    reminders,
    addNotification,
    removeNotification,
    markAsRead,
    markAllAsRead,
    clearAll,
    getUnreadCount,
    scheduleReminder,
    initialize,
    notifyBookingReminder,
    notifyBookingConfirmed,
    notifyMembershipExpiring,
    notifyNewUserRegistration,
    notifyWelcome,
    notifyBookingCancelled,
    notifyMembershipUpgraded,
    notifyUserValidated,
    notifyAdminPromotion
  };
});
